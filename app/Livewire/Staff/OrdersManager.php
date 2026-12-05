<?php

namespace App\Livewire\Staff;

use App\Models\Order;
use Illuminate\Contracts\View\View;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Gate;
use Livewire\Attributes\Layout;
use Livewire\Component;
use Livewire\WithPagination;

#[Layout('layouts.staff')]
class OrdersManager extends Component
{
    use WithPagination;

    public string $search = '';

    public string $statusFilter = '';

    public string $typeFilter = '';

    public ?int $selectedOrderId = null;

    public ?string $feedbackMessage = null;

    public ?string $errorMessage = null;

    public function updatingSearch(): void
    {
        $this->resetPage();
    }

    public function updatingStatusFilter(): void
    {
        $this->resetPage();
    }

    public function updatingTypeFilter(): void
    {
        $this->resetPage();
    }

    public function selectOrder(int $orderId): void
    {
        $this->selectedOrderId = $orderId;
    }

    public function closeOrderDetails(): void
    {
        $this->selectedOrderId = null;
    }

    public function updateOrderStatus(int $orderId, string $newStatus): void
    {
        $this->feedbackMessage = null;
        $this->errorMessage = null;

        $validStatuses = array_keys(config('restaurant.statuses', []));
        if (! in_array($newStatus, $validStatuses, true)) {
            $this->errorMessage = 'حالة الطلب غير صالحة.';
            return;
        }

        $user = auth()->user();
        if (! $user) {
            abort(403);
        }

        DB::transaction(function () use ($orderId, $newStatus, $user) {
            /** @var Order|null $order */
            $order = Order::lockForUpdate()->find($orderId);

            if (! $order) {
                $this->errorMessage = 'الطلب غير موجود.';
                return;
            }

            if ($newStatus === 'cancelled') {
                if (! Gate::forUser($user)->allows('cancel', $order)) {
                    abort(403, 'غير مصرح لك بإلغاء هذا الطلب.');
                }
            } elseif (! Gate::forUser($user)->allows('updateStatus', [$order, $newStatus])) {
                abort(403, 'غير مصرح لك بتحديث حالة الطلب إلى هذه الحالة.');
            }

            $updates = ['status' => $newStatus];
            if ($newStatus === 'delivered' && $order->payment_status === 'unpaid') {
                $updates['payment_status'] = 'paid';
            }

            $order->update($updates);
            $this->feedbackMessage = "تم تحديث حالة الطلب ({$order->order_reference}) بنجاح.";
        });
    }

    public function render(): View
    {
        $query = Order::with(['customer', 'items'])
            ->when($this->search !== '', function ($q) {
                $term = trim($this->search);
                $q->where(function ($sub) use ($term) {
                    $sub->where('order_reference', 'like', "%{$term}%")
                        ->orWhereHas('customer', function ($cq) use ($term) {
                            $cq->where('name', 'like', "%{$term}%")
                                ->orWhere('phone', 'like', "%{$term}%");
                        });
                });
            })
            ->when($this->statusFilter !== '', fn ($q) => $q->where('status', $this->statusFilter))
            ->when($this->typeFilter !== '', fn ($q) => $q->where('order_type', $this->typeFilter))
            ->latest();

        $selectedOrder = $this->selectedOrderId
            ? Order::with(['customer', 'items'])->find($this->selectedOrderId)
            : null;

        return view('livewire.staff.orders-manager', [
            'orders' => $query->paginate(12),
            'selectedOrder' => $selectedOrder,
        ]);
    }
}