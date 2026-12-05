<?php

namespace App\Livewire\Staff;

use App\Models\Category;
use App\Models\Order;
use App\Models\Product;
use App\Services\OrderPlacementService;
use Illuminate\Contracts\View\View;
use Illuminate\Support\Facades\Gate;
use Illuminate\Validation\ValidationException;
use Livewire\Attributes\Layout;
use Livewire\Component;

#[Layout('layouts.staff')]
class InternalOrderCreator extends Component
{
    public ?int $activeCategoryId = null;

    /** @var array<int, int|null> */
    public array $selectedVariants = [];

    /** @var array<string, array{key: string, product_id: int, variant_id: int|null, name: string, variant_name: string|null, price: float, quantity: int}> */
    public array $cartItems = [];

    public string $customer_name = 'عميل داخلي';

    public string $customer_phone = '';

    public string $order_type = 'takeaway';

    public string $delivery_address = '';

    public string $notes = '';

    public string $payment_method = 'cash';

    public ?Order $createdOrder = null;

    public ?string $errorMessage = null;

    public function mount(): void
    {
        $user = auth()->user();
        if (! $user || ! Gate::forUser($user)->allows('createInternal', Order::class)) {
            abort(403);
        }

        $firstCategory = Category::where('is_active', true)->orderBy('id')->first();
        $this->activeCategoryId = $firstCategory?->id;

        $products = Product::with('variants')->where('is_available', true)->get();
        foreach ($products as $product) {
            $firstVariant = $product->variants->firstWhere('is_available', true);
            $this->selectedVariants[$product->id] = $firstVariant?->id;
        }
    }

    public function selectCategory(int $categoryId): void
    {
        $this->activeCategoryId = $categoryId;
    }

    public function selectVariant(int $productId, int $variantId): void
    {
        $this->selectedVariants[$productId] = $variantId;
    }

    public function addItem(int $productId): void
    {
        $product = Product::with('variants')->where('is_available', true)->find($productId);
        if (! $product) {
            return;
        }

        $availableVariants = $product->variants->where('is_available', true);
        $variantId = null;
        $variantName = null;
        $price = 0.00;

        if ($availableVariants->isNotEmpty()) {
            $chosenId = $this->selectedVariants[$productId] ?? $availableVariants->first()->id;
            $variant = $availableVariants->firstWhere('id', $chosenId) ?? $availableVariants->first();
            $variantId = $variant->id;
            $variantName = $variant->name;
            $price = (float) $variant->price;
        } else {
            if ($product->base_price === null) {
                return;
            }
            $price = (float) $product->base_price;
        }

        $key = $product->id . ':' . ($variantId ?? 'base');
        if (isset($this->cartItems[$key])) {
            $this->cartItems[$key]['quantity'] = min(99, (int) $this->cartItems[$key]['quantity'] + 1);
        } else {
            $this->cartItems[$key] = [
                'key' => $key,
                'product_id' => $product->id,
                'variant_id' => $variantId,
                'name' => $product->name,
                'variant_name' => $variantName,
                'price' => round($price, 2),
                'quantity' => 1,
            ];
        }
    }

    public function incrementQty(string $key): void
    {
        if (isset($this->cartItems[$key])) {
            $this->cartItems[$key]['quantity'] = min(99, (int) $this->cartItems[$key]['quantity'] + 1);
        }
    }

    public function decrementQty(string $key): void
    {
        if (! isset($this->cartItems[$key])) {
            return;
        }
        $qty = (int) $this->cartItems[$key]['quantity'] - 1;
        if ($qty <= 0) {
            unset($this->cartItems[$key]);
        } else {
            $this->cartItems[$key]['quantity'] = $qty;
        }
    }

    public function removeItem(string $key): void
    {
        unset($this->cartItems[$key]);
    }

    public function getSubtotalProperty(): float
    {
        $total = 0.00;
        foreach ($this->cartItems as $item) {
            $total += ((float) $item['price']) * ((int) $item['quantity']);
        }

        return round($total, 2);
    }

    public function getDeliveryFeeProperty(): float
    {
        if (empty($this->cartItems)) {
            return 0.00;
        }

        return app(OrderPlacementService::class)->calculateDeliveryFee($this->order_type, $this->subtotal);
    }

    public function getFinalTotalProperty(): float
    {
        if (empty($this->cartItems)) {
            return 0.00;
        }

        return round(max(0, $this->subtotal + $this->deliveryFee), 2);
    }

    public function createInternalOrder(OrderPlacementService $orderService): void
    {
        $this->errorMessage = null;
        $this->createdOrder = null;

        $user = auth()->user();
        if (! $user || ! Gate::forUser($user)->allows('createInternal', Order::class)) {
            abort(403);
        }

        $validated = $this->validate([
            'customer_name' => ['required', 'string', 'min:2', 'max:120'],
            'customer_phone' => ['nullable', 'string', 'max:30'],
            'order_type' => ['required', 'in:delivery,takeaway,dine_in'],
            'delivery_address' => [
                $this->order_type === 'delivery' ? 'required' : 'nullable',
                'string',
                'max:500',
            ],
            'notes' => ['nullable', 'string', 'max:500'],
            'payment_method' => ['required', 'in:cash'],
        ], [
            'customer_name.required' => 'يرجى إدخال اسم العميل أو اسم الطلب.',
            'delivery_address.required' => 'يرجى إدخال عنوان التوصيل.',
        ]);

        $phoneToUse = trim($validated['customer_phone'] ?? '') !== ''
            ? trim($validated['customer_phone'])
            : '00000000000';

        try {
            $order = $orderService->createOrder(
                [
                    'customer_name' => $validated['customer_name'],
                    'customer_phone' => $phoneToUse,
                    'order_type' => $validated['order_type'],
                    'delivery_address' => $validated['delivery_address'] ?? null,
                    'notes' => $validated['notes'] ?? null,
                    'payment_method' => $validated['payment_method'],
                ],
                array_values($this->cartItems),
                'internal',
                $user->id
            );

            $this->createdOrder = $order->load(['items', 'customer']);
            $this->cartItems = [];
            $this->delivery_address = '';
            $this->notes = '';
        } catch (ValidationException $e) {
            $this->errorMessage = collect($e->errors())->flatten()->first() ?? 'تعذر إنشاء الطلب الداخلي.';
        }
    }

    public function render(): View
    {
        $categories = Category::where('is_active', true)->orderBy('id')->get();
        $products = Product::with(['category', 'variants'])
            ->where('is_available', true)
            ->when($this->activeCategoryId, fn ($q) => $q->where('category_id', $this->activeCategoryId))
            ->orderBy('id')
            ->get();

        return view('livewire.staff.internal-order-creator', [
            'categories' => $categories,
            'products' => $products,
        ]);
    }
}