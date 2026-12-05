<div class="space-y-8">
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3">
        <div>
            <h1 class="text-2xl sm:text-3xl font-black text-brand-brown">إدارة التصنيفات والمنتجات والمقاسات</h1>
            <p class="text-xs sm:text-sm font-bold text-brand-brown-dark/75">متاح للمدير (Admin) لإدارة قائمة المطعم والأسعار وتوافر الأصناف.</p>
        </div>
    </div>

    @if ($statusMessage)
        <div class="p-3.5 rounded-2xl bg-emerald-50 border border-emerald-200 text-emerald-800 text-xs sm:text-sm font-extrabold">
            {{ $statusMessage }}
        </div>
    @endif

    {{-- Categories Section --}}
    <div class="bg-white rounded-3xl p-5 sm:p-6 border border-brand-brown/10 shadow-xs space-y-4">
        <h2 class="text-lg font-black text-brand-brown">التصنيفات</h2>

        <form wire:submit="createCategory" class="flex flex-col sm:flex-row gap-3">
            <input type="text"
                   wire:model="newCategoryName"
                   placeholder="اسم تصنيف جديد..."
                   class="flex-1 rounded-xl border border-brand-brown/20 bg-brand-cream px-4 py-2.5 text-sm font-semibold">
            <button type="submit" class="bg-brand-brown hover:bg-brand-brown-dark text-brand-yellow font-black px-5 py-2.5 rounded-xl text-xs sm:text-sm cursor-pointer">
                + إضافة تصنيف
            </button>
        </form>
        @error('newCategoryName') <p class="text-xs text-rose-600 font-bold">{{ $message }}</p> @enderror

        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-3 pt-2">
            @foreach ($categories as $cat)
                <div wire:key="cat-card-{{ $cat->id }}" class="bg-brand-cream rounded-2xl p-3.5 border border-brand-brown/10 flex flex-col justify-between gap-2">
                    @if ($editingCategoryId === $cat->id)
                        <div class="space-y-2">
                            <input type="text" wire:model="editingCategoryName" class="w-full rounded-lg border px-2.5 py-1.5 text-xs font-bold bg-white">
                            <div class="flex gap-1.5">
                                <button type="button" wire:click="saveCategory" class="bg-brand-brown text-brand-yellow px-3 py-1 rounded-lg text-xs font-extrabold cursor-pointer">حفظ</button>
                                <button type="button" wire:click="$set('editingCategoryId', null)" class="bg-stone-200 text-stone-700 px-3 py-1 rounded-lg text-xs font-bold cursor-pointer">إلغاء</button>
                            </div>
                        </div>
                    @else
                        <div>
                            <div class="flex items-center justify-between gap-2">
                                <span class="font-black text-sm text-brand-brown">{{ $cat->name }}</span>
                                <span class="text-[11px] font-extrabold px-2 py-0.5 rounded-full {{ $cat->is_active ? 'bg-emerald-100 text-emerald-800' : 'bg-stone-200 text-stone-600' }}">
                                    {{ $cat->is_active ? 'نشط' : 'متوقف' }}
                                </span>
                            </div>
                            <p class="text-xs text-brand-brown-dark/70 font-bold mt-1">{{ $cat->products_count }} منتج</p>
                        </div>
                        <div class="flex items-center gap-2 pt-1">
                            <button type="button" wire:click="startEditCategory({{ $cat->id }})" class="text-xs font-extrabold text-brand-brown underline cursor-pointer">تعديل</button>
                            <button type="button" wire:click="toggleCategoryActive({{ $cat->id }})" class="text-xs font-extrabold text-brand-brown-dark/80 underline cursor-pointer">
                                {{ $cat->is_active ? 'تعطيل' : 'تفعيل' }}
                            </button>
                        </div>
                    @endif
                </div>
            @endforeach
        </div>
    </div>

    {{-- Product Form & List --}}
    <div class="grid grid-cols-1 lg:grid-cols-12 gap-6 items-start">
        <div class="lg:col-span-5 bg-white rounded-3xl p-5 sm:p-6 border border-brand-brown/10 shadow-xs space-y-4">
            <div class="flex items-center justify-between">
                <h2 class="text-lg font-black text-brand-brown">{{ $editingProductId ? 'تعديل منتج' : 'إضافة منتج جديد' }}</h2>
                @if ($editingProductId)
                    <button type="button" wire:click="resetProductForm" class="text-xs font-extrabold text-rose-600 underline cursor-pointer">إلغاء التعديل</button>
                @endif
            </div>

            <form wire:submit="saveProduct" class="space-y-3">
                <div>
                    <label class="block text-xs font-extrabold text-brand-brown mb-1">التصنيف *</label>
                    <select wire:model="productCategoryId" class="w-full rounded-xl border border-brand-brown/20 bg-brand-cream px-3 py-2 text-xs sm:text-sm font-bold">
                        @foreach ($categories as $cat)
                            <option value="{{ $cat->id }}">{{ $cat->name }}</option>
                        @endforeach
                    </select>
                </div>

                <div>
                    <label class="block text-xs font-extrabold text-brand-brown mb-1">اسم المنتج *</label>
                    <input type="text" wire:model="productName" class="w-full rounded-xl border border-brand-brown/20 bg-brand-cream px-3 py-2 text-xs sm:text-sm font-semibold">
                    @error('productName') <p class="text-xs text-rose-600 font-bold mt-1">{{ $message }}</p> @enderror
                </div>

                <div>
                    <label class="block text-xs font-extrabold text-brand-brown mb-1">الوصف</label>
                    <input type="text" wire:model="productDescription" class="w-full rounded-xl border border-brand-brown/20 bg-brand-cream px-3 py-2 text-xs sm:text-sm font-semibold">
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                    <div>
                        <label class="block text-xs font-extrabold text-brand-brown mb-1">السعر الأساسي (إن لم يكن له مقاسات)</label>
                        <input type="number" step="0.01" wire:model="productBasePrice" placeholder="0.00" class="w-full rounded-xl border border-brand-brown/20 bg-brand-cream px-3 py-2 text-xs sm:text-sm font-semibold">
                    </div>
                    <div>
                        <label class="block text-xs font-extrabold text-brand-brown mb-1">مسار الصورة</label>
                        <input type="text" wire:model="productImage" placeholder="images/menu/..." class="w-full rounded-xl border border-brand-brown/20 bg-brand-cream px-3 py-2 text-xs sm:text-sm font-semibold">
                    </div>
                </div>

                <div class="space-y-2 pt-2 border-t border-brand-brown/10">
                    <div class="flex items-center justify-between">
                        <span class="text-xs font-extrabold text-brand-brown">المقاسات / الخيارات وأسعارها</span>
                        <button type="button" wire:click="addVariantRow" class="text-xs font-black text-brand-brown bg-brand-yellow/40 px-2.5 py-1 rounded-lg cursor-pointer">+ مقاس</button>
                    </div>

                    @foreach ($variantRows as $idx => $vRow)
                        <div wire:key="var-row-{{ $idx }}" class="flex items-center gap-2">
                            <input type="text" wire:model="variantRows.{{ $idx }}.name" placeholder="مثال: وسط أو كبير" class="flex-1 rounded-xl border border-brand-brown/20 bg-brand-cream px-2.5 py-1.5 text-xs font-semibold">
                            <input type="number" step="0.01" wire:model="variantRows.{{ $idx }}.price" placeholder="السعر" class="w-24 rounded-xl border border-brand-brown/20 bg-brand-cream px-2.5 py-1.5 text-xs font-semibold">
                            <button type="button" wire:click="removeVariantRow({{ $idx }})" class="text-rose-600 font-black px-2 cursor-pointer">×</button>
                        </div>
                    @endforeach
                </div>

                <label class="inline-flex items-center gap-2 text-xs font-extrabold text-brand-brown cursor-pointer pt-1">
                    <input type="checkbox" wire:model="productIsAvailable" class="rounded accent-brand-brown">
                    <span>متاح للطلب</span>
                </label>

                <button type="submit" class="w-full bg-brand-brown hover:bg-brand-brown-dark text-brand-yellow font-black py-3 rounded-2xl text-sm cursor-pointer">
                    {{ $editingProductId ? 'حفظ التعديلات' : 'إضافة المنتج' }}
                </button>
            </form>
        </div>

        <div class="lg:col-span-7 bg-white rounded-3xl p-5 sm:p-6 border border-brand-brown/10 shadow-xs space-y-3">
            <h2 class="text-lg font-black text-brand-brown">المنتجات الحالية ({{ $products->count() }})</h2>
            <div class="divide-y divide-brand-brown/10">
                @foreach ($products as $prod)
                    <div wire:key="prod-list-{{ $prod->id }}" class="py-3 flex flex-col sm:flex-row sm:items-center justify-between gap-3">
                        <div class="space-y-1">
                            <div class="flex items-center gap-2 flex-wrap">
                                <span class="font-black text-sm text-brand-brown">{{ $prod->name }}</span>
                                <span class="text-[11px] bg-brand-sand text-brand-brown px-2 py-0.5 rounded-full font-bold">{{ $prod->category?->name }}</span>
                                <span class="text-[11px] font-extrabold px-2 py-0.5 rounded-full {{ $prod->is_available ? 'bg-emerald-100 text-emerald-800' : 'bg-rose-100 text-rose-800' }}">
                                    {{ $prod->is_available ? 'متاح' : 'غير متاح' }}
                                </span>
                            </div>
                            @if ($prod->variants->isNotEmpty())
                                <p class="text-xs text-brand-brown-dark/75 font-bold">
                                    المقاسات: {{ $prod->variants->map(fn ($v) => "{$v->name} (" . number_format((float) $v->price, 0) . " ج.م)")->implode('، ') }}
                                </p>
                            @elseif ($prod->base_price !== null)
                                <p class="text-xs text-brand-brown-dark/75 font-bold">السعر: {{ number_format((float) $prod->base_price, 0) }} ج.م</p>
                            @endif
                        </div>

                        <div class="flex items-center gap-2 shrink-0">
                            <button type="button" wire:click="editProduct({{ $prod->id }})" class="bg-brand-yellow/35 hover:bg-brand-yellow text-brand-brown font-extrabold px-3 py-1.5 rounded-xl text-xs cursor-pointer">
                                تعديل
                            </button>
                            <button type="button" wire:click="toggleProductAvailability({{ $prod->id }})" class="bg-brand-sand hover:bg-brand-brown hover:text-brand-yellow text-brand-brown font-extrabold px-3 py-1.5 rounded-xl text-xs cursor-pointer transition-colors">
                                {{ $prod->is_available ? 'تعطيل' : 'تفعيل' }}
                            </button>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>
    </div>
</div>