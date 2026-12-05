<div class="max-w-3xl mx-auto px-4 sm:px-6 py-12 sm:py-16">
    <div class="bg-white rounded-3xl p-6 sm:p-10 shadow-sm border border-brand-brown/10 space-y-6">
        <div class="text-center space-y-2">
            <span class="inline-block bg-brand-yellow/25 text-brand-brown font-extrabold text-xs sm:text-sm px-4 py-1 rounded-full">متابعة الطلبات</span>
            <h1 class="text-2xl sm:text-3xl font-black text-brand-brown">تتبع حالة طلبك</h1>
            <p class="text-xs sm:text-sm text-brand-brown-dark/75">أدخل رقم مرجع الطلب ورقم الهاتف المستخدم في الطلب للاطلاع على الحالة الحالية.</p>
        </div>

        <form wire:submit="trackOrder" class="grid grid-cols-1 sm:grid-cols-2 gap-4">
            <div>
                <label class="block text-xs font-extrabold text-brand-brown mb-1.5">رقم مرجع الطلب *</label>
                <input type="text"
                       wire:model="order_reference"
                       placeholder="مثال: AY-261128-XXXXX"
                       dir="ltr"
                       class="w-full rounded-xl border border-brand-brown/25 bg-brand-cream px-4 py-3 text-sm font-bold text-right focus:outline-none focus:border-brand-brown">
                @error('order_reference') <p class="text-xs text-rose-600 font-bold mt-1">{{ $message }}</p> @enderror
            </div>

            <div>
                <label class="block text-xs font-extrabold text-brand-brown mb-1.5">رقم الهاتف *</label>
                <input type="tel"
                       wire:model="phone"
                       placeholder="01xxxxxxxxx"
                       class="w-full rounded-xl border border-brand-brown/25 bg-brand-cream px-4 py-3 text-sm font-bold focus:outline-none focus:border-brand-brown">
                @error('phone') <p class="text-xs text-rose-600 font-bold mt-1">{{ $message }}</p> @enderror
            </div>

            <div class="sm:col-span-2 pt-1">
                <button type="submit"
                        class="w-full bg-brand-brown hover:bg-brand-brown-dark text-brand-yellow font-black py-3.5 rounded-2xl text-sm sm:text-base transition-colors cursor-pointer">
                    بحث عن الطلب
                </button>
            </div>
        </form>

        @if ($errorMessage)
            <div class="p-4 rounded-2xl bg-rose-50 border border-rose-200 text-rose-800 text-sm font-bold text-center">
                {{ $errorMessage }}
            </div>
        @endif

        @if ($trackedOrder)
            <div class="bg-brand-cream rounded-2xl p-5 sm:p-6 border border-brand-brown/15 space-y-5">
                <div class="flex flex-wrap items-center justify-between gap-3 pb-4 border-b border-brand-brown/10">
                    <div>
                        <span class="text-xs font-bold text-brand-brown-dark/70">رقم المرجع</span>
                        <p class="text-lg font-black text-brand-brown" dir="ltr">{{ $trackedOrder->order_reference }}</p>
                    </div>
                    <span class="px-4 py-1.5 rounded-full bg-brand-yellow text-brand-brown font-black text-xs sm:text-sm">
                        {{ config('restaurant.statuses')[$trackedOrder->status] ?? $trackedOrder->status }}
                    </span>
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-3 gap-4 text-sm">
                    <div>
                        <span class="block text-xs font-bold text-brand-brown-dark/70">تاريخ الطلب</span>
                        <span class="font-extrabold text-brand-brown">{{ $trackedOrder->created_at?->format('Y-m-d H:i') }}</span>
                    </div>
                    <div>
                        <span class="block text-xs font-bold text-brand-brown-dark/70">نوع الطلب</span>
                        <span class="font-extrabold text-brand-brown">{{ config('restaurant.order_types')[$trackedOrder->order_type] ?? $trackedOrder->order_type }}</span>
                    </div>
                    <div>
                        <span class="block text-xs font-bold text-brand-brown-dark/70">الإجمالي النهائي</span>
                        <span class="font-black text-brand-brown">{{ number_format((float) $trackedOrder->total, 2) }} ج.م</span>
                    </div>
                </div>

                <div class="space-y-2 pt-2">
                    <h3 class="text-sm font-black text-brand-brown">أصناف الطلب</h3>
                    <div class="divide-y divide-brand-brown/10 bg-white rounded-xl border border-brand-brown/10 px-4">
                        @foreach ($trackedOrder->items as $item)
                            <div class="py-2.5 flex items-center justify-between gap-2 text-xs sm:text-sm">
                                <div>
                                    <span class="font-extrabold text-brand-brown">{{ $item->product_name }}</span>
                                    @if ($item->variant_name)
                                        <span class="text-brand-brown-dark/75 font-bold">({{ $item->variant_name }})</span>
                                    @endif
                                    <span class="text-brand-brown-dark/70 font-bold">× {{ $item->quantity }}</span>
                                </div>
                                <span class="font-black text-brand-brown">{{ number_format((float) $item->line_total, 2) }} ج.م</span>
                            </div>
                        @endforeach
                    </div>
                </div>
            </div>
        @endif
    </div>
</div>