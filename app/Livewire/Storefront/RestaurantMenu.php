<?php

namespace App\Livewire\Storefront;

use App\Models\Category;
use App\Models\Product;
use Illuminate\Contracts\View\View;
use Livewire\Attributes\On;
use Livewire\Component;

class RestaurantMenu extends Component
{
    public ?int $activeCategoryId = null;

    /** @var array<int, int|null> */
    public array $selectedVariants = [];

    public int $cartCount = 0;

    public function mount(): void
    {
        $firstCategory = Category::where('is_active', true)->orderBy('id')->first();
        $this->activeCategoryId = $firstCategory?->id;

        $products = Product::with('variants')->where('is_available', true)->get();
        foreach ($products as $product) {
            $firstAvailableVariant = $product->variants->firstWhere('is_available', true);
            $this->selectedVariants[$product->id] = $firstAvailableVariant?->id;
        }
    }

    #[On('cart-updated')]
    public function syncCartCount(int $count): void
    {
        $this->cartCount = $count;
    }

    public function selectCategory(int $categoryId): void
    {
        $this->activeCategoryId = $categoryId;
        $this->dispatch('menu-category-changed');
    }

    public function selectVariant(int $productId, int $variantId): void
    {
        $product = Product::with('variants')->find($productId);
        if (! $product) {
            return;
        }

        $variant = $product->variants->firstWhere('id', $variantId);
        if ($variant && $variant->is_available) {
            $this->selectedVariants[$productId] = $variant->id;
        }
    }

    public function addToCart(int $productId): void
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

        $this->dispatch('add-item-to-cart', payload: [
            'product_id' => $product->id,
            'variant_id' => $variantId,
            'name' => $product->name,
            'variant_name' => $variantName,
            'price' => round($price, 2),
            'image' => $product->image,
        ]);
    }

    public function render(): View
    {
        $categories = Category::where('is_active', true)->orderBy('id')->get();

        $products = Product::with(['category', 'variants' => function ($q) {
            $q->orderBy('id');
        }])
            ->when($this->activeCategoryId, function ($query) {
                $query->where('category_id', $this->activeCategoryId);
            })
            ->orderBy('id')
            ->get();

        return view('livewire.storefront.restaurant-menu', [
            'categories' => $categories,
            'products' => $products,
        ]);
    }
}