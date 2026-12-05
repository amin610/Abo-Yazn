<?php

namespace App\Services;

use App\Models\Customer;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Product;
use App\Models\ProductVariant;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;

class OrderPlacementService
{
    public function calculateDeliveryFee(string $orderType, float $subtotal): float
    {
        if ($orderType !== 'delivery') {
            return 0.00;
        }

        $defaultFee = (float) config('restaurant.delivery_fee', 20.00);

        return round(max(0, $defaultFee), 2);
    }

    public function calculateDiscount(float $subtotal): float
    {
        return 0.00;
    }

    /**
     * @param  array<int, array{product_id: int, variant_id?: int|null, quantity: int}>  $rawItems
     * @param  array{
     *     customer_name: string,
     *     customer_phone: string,
     *     order_type: string,
     *     delivery_address?: string|null,
     *     notes?: string|null,
     *     payment_method?: string
     * }  $data
     */
    public function createOrder(array $data, array $rawItems, string $orderSource = 'online', ?int $createdBy = null): Order
    {
        if (empty($rawItems)) {
            throw ValidationException::withMessages([
                'cart' => 'السلة فارغة. يرجى إضافة أصناف قبل إتمام الطلب.',
            ]);
        }

        return DB::transaction(function () use ($data, $rawItems, $orderSource, $createdBy) {
            $resolvedItems = [];
            $subtotal = 0.00;

            foreach ($rawItems as $rawItem) {
                $productId = (int) ($rawItem['product_id'] ?? 0);
                $variantId = isset($rawItem['variant_id']) && $rawItem['variant_id'] !== null
                    ? (int) $rawItem['variant_id']
                    : null;
                $quantity = (int) ($rawItem['quantity'] ?? 0);

                if ($quantity < 1 || $quantity > 99) {
                    throw ValidationException::withMessages([
                        'cart' => 'كمية أحد الأصناف غير صالحة.',
                    ]);
                }

                /** @var Product|null $product */
                $product = Product::with('variants')->find($productId);

                if (! $product || ! $product->is_available) {
                    throw ValidationException::withMessages([
                        'cart' => 'أحد الأصناف المختارة غير متاح حالياً.',
                    ]);
                }

                $hasVariants = $product->variants->where('is_available', true)->isNotEmpty();
                $variantName = null;
                $unitPrice = 0.00;
                $validVariantId = null;

                if ($hasVariants) {
                    /** @var ProductVariant|null $variant */
                    $variant = ProductVariant::where('id', $variantId)
                        ->where('product_id', $product->id)
                        ->where('is_available', true)
                        ->first();

                    if (! $variant) {
                        throw ValidationException::withMessages([
                            'cart' => "يرجى اختيار مقاس متاح لصنف {$product->name}.",
                        ]);
                    }

                    $validVariantId = $variant->id;
                    $variantName = $variant->name;
                    $unitPrice = (float) $variant->price;
                } else {
                    if ($product->base_price === null) {
                        throw ValidationException::withMessages([
                            'cart' => "سعر الصنف {$product->name} غير متاح حالياً.",
                        ]);
                    }

                    $unitPrice = (float) $product->base_price;
                }

                $lineTotal = round($unitPrice * $quantity, 2);
                $subtotal = round($subtotal + $lineTotal, 2);

                $resolvedItems[] = [
                    'product_id' => $product->id,
                    'product_variant_id' => $validVariantId,
                    'product_name' => $product->name,
                    'variant_name' => $variantName,
                    'quantity' => $quantity,
                    'unit_price' => number_format($unitPrice, 2, '.', ''),
                    'line_total' => number_format($lineTotal, 2, '.', ''),
                ];
            }

            $orderType = $data['order_type'] ?? 'delivery';
            $deliveryFee = $this->calculateDeliveryFee($orderType, $subtotal);
            $discount = $this->calculateDiscount($subtotal);
            $total = round(max(0, $subtotal + $deliveryFee - $discount), 2);

            $customer = Customer::firstOrCreate(
                ['phone' => trim($data['customer_phone'])],
                ['name' => trim($data['customer_name'])]
            );

            if ($customer->name !== trim($data['customer_name'])) {
                $customer->update(['name' => trim($data['customer_name'])]);
            }

            $orderReference = $this->generateUniqueReference();

            $order = Order::create([
                'order_reference' => $orderReference,
                'customer_id' => $customer->id,
                'order_source' => $orderSource,
                'order_type' => $orderType,
                'delivery_address' => $orderType === 'delivery' ? trim((string) ($data['delivery_address'] ?? '')) : null,
                'notes' => isset($data['notes']) && trim($data['notes']) !== '' ? trim($data['notes']) : null,
                'subtotal' => number_format($subtotal, 2, '.', ''),
                'delivery_fee' => number_format($deliveryFee, 2, '.', ''),
                'discount' => number_format($discount, 2, '.', ''),
                'total' => number_format($total, 2, '.', ''),
                'payment_method' => $data['payment_method'] ?? 'cash',
                'payment_status' => 'unpaid',
                'status' => 'pending',
                'created_by' => $createdBy,
            ]);

            foreach ($resolvedItems as $item) {
                OrderItem::create([
                    'order_id' => $order->id,
                    'product_id' => $item['product_id'],
                    'product_variant_id' => $item['product_variant_id'],
                    'product_name' => $item['product_name'],
                    'variant_name' => $item['variant_name'],
                    'quantity' => $item['quantity'],
                    'unit_price' => $item['unit_price'],
                    'line_total' => $item['line_total'],
                ]);
            }

            return $order->load(['items', 'customer']);
        });
    }

    private function generateUniqueReference(): string
    {
        do {
            $ref = 'AY-' . now()->format('ymd') . '-' . strtoupper(Str::random(5));
        } while (Order::where('order_reference', $ref)->exists());

        return $ref;
    }
}