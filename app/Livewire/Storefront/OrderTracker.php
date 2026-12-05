<?php

namespace App\Livewire\Storefront;

use App\Models\Order;
use Illuminate\Contracts\View\View;
use Livewire\Component;
use Livewire\Attributes\Layout;

#[Layout('layouts.storefront')]

class OrderTracker extends Component
{
    public string $order_reference = '';

    public string $phone = '';

    public ?Order $trackedOrder = null;

    public ?string $errorMessage = null;

    public function trackOrder(): void
    {
        $this->errorMessage = null;
        $this->trackedOrder = null;

        $this->validate([
            'order_reference' => ['required', 'string', 'max:50'],
            'phone' => ['required', 'string', 'max:30'],
        ], [
            'order_reference.required' => 'يرجى إدخال رقم مرجع الطلب.',
            'phone.required' => 'يرجى إدخال رقم الهاتف للتحقق.',
        ]);

        $ref = strtoupper(trim($this->order_reference));
        $cleanPhone = trim($this->phone);

        $order = Order::with(['items', 'customer'])
            ->where('order_reference', $ref)
            ->whereHas('customer', function ($q) use ($cleanPhone) {
                $q->where('phone', $cleanPhone);
            })
            ->first();

        if (! $order) {
            $this->errorMessage = 'لم يتم العثور على طلب مطابق لرقم المرجع ورقم الهاتف المدخلين.';
            return;
        }

        $this->trackedOrder = $order;
    }

    public function render(): View
    {
        return view('livewire.storefront.order-tracker');
    }
}