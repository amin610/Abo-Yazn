<?php

namespace App\Livewire\Storefront;

use App\Services\OrderPlacementService;
use Illuminate\Contracts\View\View;
use Illuminate\Support\Facades\Session;
use Illuminate\Validation\ValidationException;
use Livewire\Attributes\On;
use Livewire\Component;

class CartCheckout extends Component
{
    public bool $isOpen = false;

    public bool $showCheckout = false;

    /** @var array<string, array{key: string, product_id: int, variant_id: int|null, name: string, variant_name: string|null, price: float, quantity: int, image: string|null}> */
    public array $items = [];

    public string $customer_name = '';

    public string $customer_phone = '';

    public string $order_type = 'delivery';

    public string $delivery_address = '';

    public string $notes = '';

    public string $payment_method = 'cash';

    public ?string $confirmedOrderReference = null;

    public ?string $confirmedOrderPhone = null;

    public ?string $confirmedOrderTotal = null;

    public ?string $cartError = null;

    public function mount(): void
    {
        $saved = Session::get('abu_yazan_cart', []);
        if (is_array($saved)) {
            $this->items = $saved;
        }
        $this->emitCartCount();
    }

    #[On('open-cart')]
    public function openCart(): void
    {
        $this->isOpen = true;
        $this->cartError = null;
        $this->dispatch('cart-drawer-opened');
    }

    public function closeCart(): void
    {
        $this->isOpen = false;
        $this->showCheckout = false;
    }

    public function toggleCheckout(): void
    {
        if (empty($this->items)) {
            $this->cartError = 'أضف صنفاً واحداً على الأقل قبل الانتقال لإتمام الطلب.';
            return;
        }

        $this->cartError = null;
        $this->showCheckout = ! $this->showCheckout;
    }

    #[On('add-item-to-cart')]
    public function addItem(array $payload): void
    {
        $productId = (int) ($payload['product_id'] ?? 0);
        $variantId = isset($payload['variant_id']) && $payload['variant_id'] !== null
            ? (int) $payload['variant_id']
            : null;

        if ($productId <= 0) {
            return;
        }

        $key = $productId . ':' . ($variantId ?? 'base');

        if (isset($this->items[$key])) {
            $this->items[$key]['quantity'] = min(99, (int) $this->items[$key]['quantity'] + 1);
        } else {
            $this->items[$key] = [
                'key' => $key,
                'product_id' => $productId,
                'variant_id' => $variantId,
                'name' => (string) ($payload['name'] ?? ''),
                'variant_name' => $payload['variant_name'] ?? null,
                'price' => round((float) ($payload['price'] ?? 0), 2),
                'quantity' => 1,
                'image' => $payload['image'] ?? null,
            ];
        }

        $this->cartError = null;
        $this->confirmedOrderReference = null;
        $this->persistCart();
        $this->isOpen = true;
        $this->dispatch('cart-drawer-opened');
    }

    public function incrementItem(string $key): void
    {
        if (! isset($this->items[$key])) {
            return;
        }
        $this->items[$key]['quantity'] = min(99, (int) $this->items[$key]['quantity'] + 1);
        $this->persistCart();
    }

    public function decrementItem(string $key): void
    {
        if (! isset($this->items[$key])) {
            return;
        }
        $newQty = (int) $this->items[$key]['quantity'] - 1;
        if ($newQty <= 0) {
            unset($this->items[$key]);
        } else {
            $this->items[$key]['quantity'] = $newQty;
        }
        $this->persistCart();
    }

    public function removeItem(string $key): void
    {
        if (isset($this->items[$key])) {
            unset($this->items[$key]);
            $this->persistCart();
        }
    }

    public function getSubtotalProperty(): float
    {
        $sum = 0.00;
        foreach ($this->items as $item) {
            $sum += ((float) $item['price']) * ((int) $item['quantity']);
        }

        return round($sum, 2);
    }

    public function getDeliveryFeeProperty(): float
    {
        if (empty($this->items)) {
            return 0.00;
        }

        return app(OrderPlacementService::class)->calculateDeliveryFee($this->order_type, $this->subtotal);
    }

    public function getDiscountProperty(): float
    {
        return app(OrderPlacementService::class)->calculateDiscount($this->subtotal);
    }

    public function getFinalTotalProperty(): float
    {
        if (empty($this->items)) {
            return 0.00;
        }

        return round(max(0, $this->subtotal + $this->deliveryFee - $this->discount), 2);
    }

    public function submitOrder(OrderPlacementService $orderService): void
    {
        $this->cartError = null;

        $rules = [
            'customer_name' => ['required', 'string', 'min:2', 'max:120'],
            'customer_phone' => ['required', 'string', 'min:8', 'max:30'],
            'order_type' => ['required', 'in:delivery,takeaway,dine_in'],
            'delivery_address' => [
                $this->order_type === 'delivery' ? 'required' : 'nullable',
                'string',
                'max:500',
            ],
            'notes' => ['nullable', 'string', 'max:500'],
            'payment_method' => ['required', 'in:cash'],
        ];

        $messages = [
            'customer_name.required' => 'يرجى إدخال الاسم.',
            'customer_phone.required' => 'يرجى إدخال رقم الهاتف.',
            'order_type.required' => 'يرجى اختيار نوع الطلب.',
            'delivery_address.required' => 'يرجى إدخال عنوان التوصيل.',
        ];

        $validated = $this->validate($rules, $messages);

        try {
            $order = $orderService->createOrder(
                [
                    'customer_name' => $validated['customer_name'],
                    'customer_phone' => $validated['customer_phone'],
                    'order_type' => $validated['order_type'],
                    'delivery_address' => $validated['delivery_address'] ?? null,
                    'notes' => $validated['notes'] ?? null,
                    'payment_method' => $validated['payment_method'],
                ],
                array_values($this->items),
                'online',
                null
            );

            $this->confirmedOrderReference = $order->order_reference;
            $this->confirmedOrderPhone = $validated['customer_phone'];
            $this->confirmedOrderTotal = number_format((float) $order->total, 2);

            $this->items = [];
            $this->showCheckout = false;
            $this->delivery_address = '';
            $this->notes = '';
            $this->persistCart();
        } catch (ValidationException $e) {
            $this->cartError = collect($e->errors())->flatten()->first() ?? 'تعذر إتمام الطلب، يرجى مراجعة البيانات.';
        }
    }

    private function persistCart(): void
    {
        Session::put('abu_yazan_cart', $this->items);
        $this->emitCartCount();
    }

    private function emitCartCount(): void
    {
        $count = 0;
        foreach ($this->items as $item) {
            $count += (int) $item['quantity'];
        }
        $this->dispatch('cart-updated', count: $count);
    }

    public function render(): View
    {
        return view('livewire.storefront.cart-checkout');
    }
}