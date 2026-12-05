<div class="grid grid-cols-1 lg:grid-cols-12 gap-6 items-start">
    <div class="lg:col-span-7 space-y-5">
        <div>
            <h1 class="text-2xl sm:text-3xl font-black text-brand-brown">إنشاء طلب داخلي</h1>
            <p class="text-xs sm:text-sm font-bold text-brand-brown-dark/75">تسجيل طلب مباشر من الكاشير أو الفرع مع حساب الأسعار تلقائياً.</p>
        </div>

        @if ($createdOrder)
            <div class="p-4 rounded-2xl bg-emerald-50 border border-emerald-200 text-emerald-900 text-xs sm:text-sm font-extrabold flex flex-wrap items-center justify-between gap-2">
                <span>تم تسجيل الطلب الداخلي برقم مرجع: <strong dir="ltr">{{ $createdOrder->order_reference }}</strong> ({{ number_format((float) $createdOrder->total, 2) }} ج.م)</span>
                <a href="{{ route('staff.dashboard') }}" class="underline font-black">عرض في إدارة الطلبات</a>
            </div>
        @endif

        <div class="flex items-center gap-2 overflow-x-auto pb-2">
            @foreach ($categories as $cat)
                <button type="button"
                        wire:click="selectCategory({{ $cat->id }})"
                        class="shrink-0 px-4 py-2 rounded-xl text-xs sm:text-sm font-extrabold border cursor-pointer {{ $activeCategoryId === $cat->id ? 'bg-brand-brown text-brand-yellow border-brand-brown' : 'bg-white text-brand-brown border-brand-brown/15' }}">
                    {{ $cat->name }}
                </button>
            @endforeach
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
            @foreach ($products as $product)
                @php
                    $variants = $product->variants->where('is_available', true)->values();
                    $hasVariants = $variants->isNotEmpty();
                    $chosenId = $selectedVariants[$product->id] ?? ($variants->first()->id ?? null);
                    $chosenVariant = $hasVariants ? ($variants->firstWhere('id', $chosenId) ?? $variants->first()) : null;
                    $price = $hasVariants ? (float) ($chosenVariant?->price ?? 0) : (float) ($product->base_price ?? 0);
                @endphp
                <div wire:key="pos-prod-{{ $product->id }}" class="bg-white rounded-2xl p-4 border border-brand-brown/10 shadow-2xs flex flex-col justify-between gap-3">
                    <div class="space-y-2">
                        <div class="flex items-center justify-between gap-2">
                            <h3 class="font-black text-brand-brown text-sm sm:text-base">{{ $product->name }}</h3>
                            <span class="font-black text-brand-brown text-sm">{{ number_format($price, 0) }} ج.م</span>
                        </div>
                        @if ($hasVariants)
                            <div class="flex flex-wrap gap-1.5">
                                @foreach ($variants as $v)
                                    <button type="button"
                                            wire:click="selectVariant({{ $product->id }}, {{ $v->id }})"
                                            class="px-2.5 py-1 rounded-lg text-xs font-bold border cursor-pointer {{ ($chosenVariant && $chosenVariant->id === $v->id) ? 'bg-brand-yellow text-brand-brown border-brand-brown' : 'bg-brand-cream text-brand-brown-dark border-brand-brown/15' }}">
                                        {{ $v->name }}
                                    </button>
                                @endforeach
                            </div>
                        @endif
                    </div>

                    <button type="button"
                            wire:click="addItem({{ $product->id }})"
                            class="w-full bg-brand-brown hover:bg-brand-brown-dark text-brand-yellow font-black py-2 rounded-xl text-xs cursor-pointer">
                        إضافة للطلب
                    </button>
                </div>
            @endforeach
        </div>
    </div>

    <div class="lg:col-span-5 bg-white rounded-3xl p-5 sm:p-6 border border-brand-brown/15 shadow-sm space-y-4">
        <h2 class="text-lg font-black text-brand-brown border-b border-brand-brown/10 pb-3">ملخص الطلب الداخلي</h2>

        @if ($errorMessage)
            <div class="p-3 rounded-xl bg-rose-50 border border-rose-200 text-rose-800 text-xs font-bold">{{ $errorMessage }}</div>
        @endif

        <div class="space-y-2 max-h-64 overflow-y-auto">
            @forelse ($cartItems as $item)
                <div wire:key="pos-item-{{ $item['key'] }}" class="flex items-center justify-between gap-2 bg-brand-cream p-2.5 rounded-xl text-xs">
                    <div>
                        <p class="font-black text-brand-brown">{{ $item['name'] }} @if($item['variant_name']) ({{ $item['variant_name'] }}) @endif</p>
                        <p class="font-bold text-brand-brown-dark/75">{{ number_format((float) $item['price'] * (int) $item['quantity'], 2) }} ج.م</p>
                    </div>
                    <div class="flex items-center gap-1">
                        <button type="button" wire:click="decrementQty('{{ $item['key'] }}')" class="w-7 h-7 rounded bg-white border font-black cursor-pointer">-</button>
                        <span class="w-6 text-center font-black">{{ $item['quantity'] }}</span>
                        <button type="button" wire:click="incrementQty('{{ $item['key'] }}')" class="w-7 h-7 rounded bg-white border font-black cursor-pointer">+</button>
                        <button type="button" wire:click="removeItem('{{ $item['key'] }}')" class="px-1.5 text-rose-600 font-black cursor-pointer">×</button>
                    </div>
                </div>
            @empty
                <p class="text-xs text-brand-brown-dark/70 font-bold text-center py-6">اختر أصنافاً من القائمة لإضافتها للطلب.</p>
            @endforelse
        </div>

        <form wire:submit="createInternalOrder" class="space-y-3 pt-2 border-t border-brand-brown/10">
            <div>
                <label class="block text-xs font-extrabold text-brand-brown mb-1">اسم العميل / المرجع *</label>
                <input type="text" wire:model="customer_name" class="w-full rounded-xl border border-brand-brown/20 bg-brand-cream px-3 py-2 text-xs sm:text-sm font-semibold">
                @error('customer_name') <p class="text-xs text-rose-600 font-bold mt-1">{{ $message }}</p> @enderror
            </div>

            <div>
                <label class="block text-xs font-extrabold text-brand-brown mb-1">رقم الهاتف (اختياري)</label>
                <input type="tel" wire:model="customer_phone" placeholder="01xxxxxxxxx" class="w-full rounded-xl border border-brand-brown/20 bg-brand-cream px-3 py-2 text-xs sm:text-sm font-semibold">
            </div>

            <div>
                <label class="block text-xs font-extrabold text-brand-brown mb-1">نوع الطلب</label>
                <select wire:model.live="order_type" class="w-full rounded-xl border border-brand-brown/20 bg-brand-cream px-3 py-2 text-xs sm:text-sm font-bold">
                    @foreach (config('restaurant.order_types', []) as $k => $label)
                        <option value="{{ $k }}">{{ $label }}</option>
                    @endforeach
                </select>
            </div>

            @if ($order_type === 'delivery')
                <div>
                    <label class="block text-xs font-extrabold text-brand-brown mb-1">عنوان التوصيل *</label>
                    <input type="text" wire:model="delivery_address" class="w-full rounded-xl border border-brand-brown/20 bg-brand-cream px-3 py-2 text-xs sm:text-sm font-semibold">
                    @error('delivery_address') <p class="text-xs text-rose-600 font-bold mt-1">{{ $message }}</p> @enderror
                </div>
            @endif

            <div>
                <label class="block text-xs font-extrabold text-brand-brown mb-1">ملاحظات</label>
                <input type="text" wire:model="notes" class="w-full rounded-xl border border-brand-brown/20 bg-brand-cream px-3 py-2 text-xs sm:text-sm font-semibold">
            </div>

            <div class="bg-brand-sand rounded-xl p-3 space-y-1 text-xs font-extrabold">
                <div class="flex justify-between"><span>المجموع الفرعي:</span><span>{{ number_format($this->subtotal, 2) }} ج.م</span></div>
                <div class="flex justify-between"><span>رسوم التوصيل:</span><span>{{ number_format($this->deliveryFee, 2) }} ج.م</span></div>
                <div class="flex justify-between text-sm sm:text-base font-black text-brand-brown pt-1 border-t border-brand-brown/10">
                    <span>الإجمالي النهائي:</span>
                    <span>{{ number_format($this->finalTotal, 2) }} ج.م</span>
                </div>
            </div>

            <button type="submit"
                    class="w-full bg-brand-yellow hover:bg-brand-yellow-dark text-brand-brown font-black py-3 rounded-2xl text-sm cursor-pointer">
                حفظ الطلب الداخلي
            </button>
        </form>
    </div>
</div>