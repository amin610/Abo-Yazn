<?php

namespace App\Livewire\Staff;

use App\Services\SalesReportService;
use Illuminate\Contracts\View\View;
use Livewire\Attributes\Layout;
use Livewire\Component;
use Livewire\WithPagination;
use Symfony\Component\HttpFoundation\StreamedResponse;

#[Layout('layouts.staff')]
class ReportsAnalytics extends Component
{
    use WithPagination;

    public string $preset = '30d';

    public string $date_from = '';

    public string $date_to = '';

    public string $order_type = '';

    public string $order_source = '';

    public string $status = '';

    public string $search = '';

    public function mount(): void
    {
        if (auth()->user()?->role !== 'admin') {
            abort(403, 'التقارير والتحليلات متاحة للمدير فقط.');
        }

        $this->date_from = now()->subDays(29)->format('Y-m-d');
        $this->date_to = now()->format('Y-m-d');
    }

    public function updatedPreset(): void
    {
        if ($this->preset === 'today') {
            $this->date_from = now()->format('Y-m-d');
            $this->date_to = now()->format('Y-m-d');
        } elseif ($this->preset === '7d') {
            $this->date_from = now()->subDays(6)->format('Y-m-d');
            $this->date_to = now()->format('Y-m-d');
        } elseif ($this->preset === '30d') {
            $this->date_from = now()->subDays(29)->format('Y-m-d');
            $this->date_to = now()->format('Y-m-d');
        }

        $this->resetPage();
        $this->dispatchChartUpdate();
    }

    public function updatedDateFrom(): void
    {
        $this->preset = 'custom';
        $this->resetPage();
        $this->dispatchChartUpdate();
    }

    public function updatedDateTo(): void
    {
        $this->preset = 'custom';
        $this->resetPage();
        $this->dispatchChartUpdate();
    }

    public function updatedOrderType(): void
    {
        $this->resetPage();
        $this->dispatchChartUpdate();
    }

    public function updatedOrderSource(): void
    {
        $this->resetPage();
        $this->dispatchChartUpdate();
    }

    public function updatedStatus(): void
    {
        $this->resetPage();
        $this->dispatchChartUpdate();
    }

    public function updatedSearch(): void
    {
        $this->resetPage();
    }

    public function resetFilters(): void
    {
        $this->preset = '30d';
        $this->date_from = now()->subDays(29)->format('Y-m-d');
        $this->date_to = now()->format('Y-m-d');
        $this->order_type = '';
        $this->order_source = '';
        $this->status = '';
        $this->search = '';
        $this->resetPage();
        $this->dispatchChartUpdate();
    }

    public function exportCsv(SalesReportService $reportService): StreamedResponse
    {
        if (auth()->user()?->role !== 'admin') {
            abort(403);
        }

        $csv = $reportService->exportCsvContent($this->currentFilters());
        $filename = 'abu-yazan-report-' . now()->format('Y-m-d') . '.csv';

        return response()->streamDownload(function () use ($csv) {
            echo $csv;
        }, $filename, [
            'Content-Type' => 'text/csv; charset=UTF-8',
        ]);
    }

    /**
     * @return array<string, mixed>
     */
    private function currentFilters(): array
    {
        return [
            'preset' => $this->preset,
            'date_from' => $this->date_from,
            'date_to' => $this->date_to,
            'order_type' => $this->order_type,
            'order_source' => $this->order_source,
            'status' => $this->status,
            'search' => $this->search,
        ];
    }

    private function dispatchChartUpdate(): void
    {
        $summary = app(SalesReportService::class)->buildSummary($this->currentFilters());

        $this->dispatch('report-chart-updated', data: [
            'labels' => $summary['chart_labels'],
            'revenues' => $summary['chart_revenues'],
            'orders' => $summary['chart_order_counts'],
        ]);
    }

    public function render(SalesReportService $reportService): View
    {
        $filters = $this->currentFilters();
        $summary = $reportService->buildSummary($filters);
        $orders = $reportService->filteredOrdersQuery($filters)->latest()->paginate(10);

        return view('livewire.staff.reports-analytics', [
            'summary' => $summary,
            'orders' => $orders,
        ]);
    }
}