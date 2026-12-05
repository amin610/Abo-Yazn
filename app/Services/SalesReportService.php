<?php

namespace App\Services;

use App\Models\Order;
use Carbon\Carbon;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Support\Facades\DB;

class SalesReportService
{
    /**
     * @param  array{
     *     preset?: string,
     *     date_from?: string|null,
     *     date_to?: string|null,
     *     order_type?: string|null,
     *     order_source?: string|null,
     *     status?: string|null,
     *     search?: string|null
     * }  $filters
     * @return array{0: Carbon, 1: Carbon}
     */
    public function resolveDateRange(array $filters): array
    {
        $now = now();
        $preset = $filters['preset'] ?? '30d';

        return match ($preset) {
            'today' => [$now->copy()->startOfDay(), $now->copy()->endOfDay()],
            '7d' => [$now->copy()->subDays(6)->startOfDay(), $now->copy()->endOfDay()],
            'custom' => [
                ! empty($filters['date_from'])
                    ? Carbon::parse($filters['date_from'])->startOfDay()
                    : $now->copy()->subDays(29)->startOfDay(),
                ! empty($filters['date_to'])
                    ? Carbon::parse($filters['date_to'])->endOfDay()
                    : $now->copy()->endOfDay(),
            ],
            default => [$now->copy()->subDays(29)->startOfDay(), $now->copy()->endOfDay()],
        };
    }

    /**
     * @param  array<string, mixed>  $filters
     */
    public function filteredOrdersQuery(array $filters): Builder
    {
        [$from, $to] = $this->resolveDateRange($filters);

        return Order::query()
            ->with(['customer', 'items'])
            ->whereBetween('created_at', [$from, $to])
            ->when(! empty($filters['order_type']), fn (Builder $q) => $q->where('order_type', $filters['order_type']))
            ->when(! empty($filters['order_source']), fn (Builder $q) => $q->where('order_source', $filters['order_source']))
            ->when(! empty($filters['status']), fn (Builder $q) => $q->where('status', $filters['status']))
            ->when(! empty($filters['search']), function (Builder $q) use ($filters) {
                $term = trim((string) $filters['search']);
                $q->where(function (Builder $sub) use ($term) {
                    $sub->where('order_reference', 'like', "%{$term}%")
                        ->orWhereHas('customer', function (Builder $cq) use ($term) {
                            $cq->where('name', 'like', "%{$term}%")
                                ->orWhere('phone', 'like', "%{$term}%");
                        });
                });
            });
    }

    /**
     * @param  array<string, mixed>  $filters
     * @return array<string, mixed>
     */
    public function buildSummary(array $filters): array
    {
        [$from, $to] = $this->resolveDateRange($filters);
        $baseQuery = $this->filteredOrdersQuery($filters);

        $totalOrders = (clone $baseQuery)->count();
        $cancelledOrders = (clone $baseQuery)->where('status', 'cancelled')->count();
        $deliveredOrders = (clone $baseQuery)->where('status', 'delivered')->count();

        $activeRevenueQuery = (clone $baseQuery)->where('status', '!=', 'cancelled');
        $activeOrdersCount = (clone $activeRevenueQuery)->count();
        $grossRevenue = (float) ((clone $activeRevenueQuery)->sum('total') ?? 0);
        $averageOrderValue = $activeOrdersCount > 0 ? round($grossRevenue / $activeOrdersCount, 2) : 0.00;

        $onlineOrdersCount = (clone $baseQuery)->where('order_source', 'online')->count();
        $internalOrdersCount = (clone $baseQuery)->where('order_source', 'internal')->count();

        $dailyRows = (clone $baseQuery)
            ->where('status', '!=', 'cancelled')
            ->select(
                DB::raw('DATE(created_at) as day_date'),
                DB::raw('COUNT(*) as orders_count'),
                DB::raw('SUM(total) as revenue_total')
            )
            ->groupBy('day_date')
            ->orderBy('day_date')
            ->get();

        $chartLabels = [];
        $chartRevenues = [];
        $chartOrderCounts = [];

        foreach ($dailyRows as $row) {
            $chartLabels[] = (string) $row->day_date;
            $chartRevenues[] = round((float) $row->revenue_total, 2);
            $chartOrderCounts[] = (int) $row->orders_count;
        }

        $topProducts = DB::table('order_items')
            ->join('orders', 'order_items.order_id', '=', 'orders.id')
            ->whereBetween('orders.created_at', [$from, $to])
            ->where('orders.status', '!=', 'cancelled')
            ->when(! empty($filters['order_type']), fn ($q) => $q->where('orders.order_type', $filters['order_type']))
            ->when(! empty($filters['order_source']), fn ($q) => $q->where('orders.order_source', $filters['order_source']))
            ->select(
                'order_items.product_name',
                'order_items.variant_name',
                DB::raw('SUM(order_items.quantity) as total_qty'),
                DB::raw('SUM(order_items.line_total) as total_sales')
            )
            ->groupBy('order_items.product_name', 'order_items.variant_name')
            ->orderByDesc('total_qty')
            ->limit(8)
            ->get();

        return [
            'from' => $from->format('Y-m-d'),
            'to' => $to->format('Y-m-d'),
            'total_orders' => $totalOrders,
            'active_orders' => $activeOrdersCount,
            'delivered_orders' => $deliveredOrders,
            'cancelled_orders' => $cancelledOrders,
            'online_orders' => $onlineOrdersCount,
            'internal_orders' => $internalOrdersCount,
            'gross_revenue' => round($grossRevenue, 2),
            'average_order_value' => $averageOrderValue,
            'chart_labels' => $chartLabels,
            'chart_revenues' => $chartRevenues,
            'chart_order_counts' => $chartOrderCounts,
            'top_products' => $topProducts,
        ];
    }

    /**
     * @param  array<string, mixed>  $filters
     */
    public function exportCsvContent(array $filters): string
    {
        $orders = $this->filteredOrdersQuery($filters)->latest()->get();

        $handle = fopen('php://temp', 'r+');
        fwrite($handle, "\xEF\xBB\xBF");

        fputcsv($handle, [
            'رقم المرجع',
            'التاريخ',
            'اسم العميل',
            'رقم الهاتف',
            'المصدر',
            'نوع الطلب',
            'الحالة',
            'المجموع الفرعي',
            'رسوم التوصيل',
            'الخصم',
            'الإجمالي النهائي',
        ]);

        $types = config('restaurant.order_types', []);
        $statuses = config('restaurant.statuses', []);

        foreach ($orders as $order) {
            fputcsv($handle, [
                $order->order_reference,
                $order->created_at?->format('Y-m-d H:i'),
                $order->customer?->name ?? '',
                $order->customer?->phone ?? '',
                $order->order_source === 'internal' ? 'داخلي' : 'أونلاين',
                $types[$order->order_type] ?? $order->order_type,
                $statuses[$order->status] ?? $order->status,
                number_format((float) $order->subtotal, 2, '.', ''),
                number_format((float) $order->delivery_fee, 2, '.', ''),
                number_format((float) $order->discount, 2, '.', ''),
                number_format((float) $order->total, 2, '.', ''),
            ]);
        }

        rewind($handle);
        $csv = (string) stream_get_contents($handle);
        fclose($handle);

        return $csv;
    }
}