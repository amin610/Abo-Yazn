<?php

namespace App\Livewire\Staff;

use App\Models\Category;
use App\Models\Product;
use App\Models\ProductVariant;
use Illuminate\Contracts\View\View;
use Illuminate\Support\Str;
use Livewire\Attributes\Layout;
use Livewire\Component;

#[Layout('layouts.staff')]
class CatalogManager extends Component
{
    public string $newCategoryName = '';

    public ?int $editingCategoryId = null;

    public string $editingCategoryName = '';

    public int $productCategoryId = 0;

    public string $productName = '';

    public string $productDescription = '';

    public string $productImage = '';

    public string $productBasePrice = '';

    public bool $productIsAvailable = true;

    public ?int $editingProductId = null;

    /** @var array<int, array{id?: int|null, name: string, price: string, is_available: bool}> */
    public array $variantRows = [];

    public ?string $statusMessage = null;

    public function mount(): void
    {
        if (auth()->user()?->role !== 'admin') {
            abort(403);
        }

        $firstCat = Category::orderBy('id')->first();
        $this->productCategoryId = $firstCat?->id ?? 0;
        $this->resetVariantRows();
    }

    public function resetVariantRows(): void
    {
        $this->variantRows = [
            ['name' => '', 'price' => '', 'is_available' => true],
        ];
    }

    public function addVariantRow(): void
    {
        $this->variantRows[] = ['name' => '', 'price' => '', 'is_available' => true];
    }

    public function removeVariantRow(int $index): void
    {
        unset($this->variantRows[$index]);
        $this->variantRows = array_values($this->variantRows);
        if (empty($this->variantRows)) {
            $this->resetVariantRows();
        }
    }

    public function createCategory(): void
    {
        $this->validate([
            'newCategoryName' => ['required', 'string', 'min:2', 'max:120'],
        ], [
            'newCategoryName.required' => 'يرجى إدخال اسم التصنيف.',
        ]);

        $name = trim($this->newCategoryName);
        Category::create([
            'name' => $name,
            'slug' => Str::slug($name) ?: 'cat-' . Str::random(6),
            'is_active' => true,
        ]);

        $this->newCategoryName = '';
        $this->statusMessage = 'تمت إضافة التصنيف بنجاح.';
    }

    public function startEditCategory(int $id): void
    {
        $cat = Category::findOrFail($id);
        $this->editingCategoryId = $cat->id;
        $this->editingCategoryName = $cat->name;
    }

    public function saveCategory(): void
    {
        if (! $this->editingCategoryId) {
            return;
        }

        $this->validate([
            'editingCategoryName' => ['required', 'string', 'min:2', 'max:120'],
        ]);

        $cat = Category::findOrFail($this->editingCategoryId);
        $cat->update(['name' => trim($this->editingCategoryName)]);
        $this->editingCategoryId = null;
        $this->editingCategoryName = '';
        $this->statusMessage = 'تم تحديث اسم التصنيف.';
    }

    public function toggleCategoryActive(int $id): void
    {
        $cat = Category::findOrFail($id);
        $cat->update(['is_active' => ! $cat->is_active]);
        $this->statusMessage = 'تم تحديث حالة التصنيف.';
    }

    public function editProduct(int $id): void
    {
        $product = Product::with('variants')->findOrFail($id);
        $this->editingProductId = $product->id;
        $this->productCategoryId = $product->category_id;
        $this->productName = $product->name;
        $this->productDescription = (string) ($product->description ?? '');
        $this->productImage = (string) ($product->image ?? '');
        $this->productBasePrice = $product->base_price !== null ? (string) $product->base_price : '';
        $this->productIsAvailable = (bool) $product->is_available;

        if ($product->variants->isNotEmpty()) {
            $this->variantRows = $product->variants->map(fn (ProductVariant $v) => [
                'id' => $v->id,
                'name' => $v->name,
                'price' => (string) $v->price,
                'is_available' => (bool) $v->is_available,
            ])->values()->toArray();
        } else {
            $this->resetVariantRows();
        }
    }

    public function resetProductForm(): void
    {
        $this->editingProductId = null;
        $this->productName = '';
        $this->productDescription = '';
        $this->productImage = '';
        $this->productBasePrice = '';
        $this->productIsAvailable = true;
        $this->resetVariantRows();
    }

    public function saveProduct(): void
    {
        $this->validate([
            'productCategoryId' => ['required', 'integer', 'exists:categories,id'],
            'productName' => ['required', 'string', 'min:2', 'max:150'],
            'productDescription' => ['nullable', 'string', 'max:500'],
            'productImage' => ['nullable', 'string', 'max:255'],
            'productBasePrice' => ['nullable', 'numeric', 'min:0', 'max:999999.99'],
            'productIsAvailable' => ['boolean'],
        ], [
            'productCategoryId.required' => 'يرجى اختيار التصنيف.',
            'productName.required' => 'يرجى إدخال اسم المنتج.',
        ]);

        $filledVariants = collect($this->variantRows)
            ->filter(fn ($row) => trim((string) ($row['name'] ?? '')) !== '' && ($row['price'] ?? '') !== '')
            ->values();

        $basePriceVal = $this->productBasePrice !== ''
            ? number_format((float) $this->productBasePrice, 2, '.', '')
            : null;

        $imagePath = trim($this->productImage) !== '' ? trim($this->productImage) : null;

        if ($this->editingProductId) {
            $product = Product::findOrFail($this->editingProductId);
            $product->update([
                'category_id' => $this->productCategoryId,
                'name' => trim($this->productName),
                'slug' => Str::slug(trim($this->productName)) ?: $product->slug,
                'description' => trim($this->productDescription) !== '' ? trim($this->productDescription) : null,
                'image' => $imagePath,
                'base_price' => $basePriceVal,
                'is_available' => $this->productIsAvailable,
            ]);
        } else {
            $product = Product::create([
                'category_id' => $this->productCategoryId,
                'name' => trim($this->productName),
                'slug' => Str::slug(trim($this->productName)) . '-' . Str::random(4),
                'description' => trim($this->productDescription) !== '' ? trim($this->productDescription) : null,
                'image' => $imagePath,
                'base_price' => $basePriceVal,
                'is_available' => $this->productIsAvailable,
            ]);
        }

        $keptIds = [];
        foreach ($filledVariants as $row) {
            $vName = trim((string) $row['name']);
            $vPrice = number_format((float) $row['price'], 2, '.', '');
            $vAvail = (bool) ($row['is_available'] ?? true);

            if (! empty($row['id'])) {
                $variant = ProductVariant::where('product_id', $product->id)->find($row['id']);
                if ($variant) {
                    $variant->update([
                        'name' => $vName,
                        'price' => $vPrice,
                        'is_available' => $vAvail,
                    ]);
                    $keptIds[] = $variant->id;
                    continue;
                }
            }

            $createdVariant = ProductVariant::create([
                'product_id' => $product->id,
                'name' => $vName,
                'price' => $vPrice,
                'is_available' => $vAvail,
            ]);
            $keptIds[] = $createdVariant->id;
        }

        $product->variants()->whereNotIn('id', $keptIds)->delete();

        $this->statusMessage = $this->editingProductId ? 'تم تحديث بيانات المنتج والمقاسات.' : 'تمت إضافة المنتج الجديد بنجاح.';
        $this->resetProductForm();
    }

    public function toggleProductAvailability(int $id): void
    {
        $product = Product::findOrFail($id);
        $product->update(['is_available' => ! $product->is_available]);
        $this->statusMessage = 'تم تحديث توفر المنتج.';
    }

    public function render(): View
    {
        return view('livewire.staff.catalog-manager', [
            'categories' => Category::withCount('products')->orderBy('id')->get(),
            'products' => Product::with(['category', 'variants'])->orderBy('id')->get(),
        ]);
    }
}
