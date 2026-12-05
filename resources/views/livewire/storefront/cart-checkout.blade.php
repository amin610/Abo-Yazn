<div>
    {{-- Order Confirmation Banner if order just placed --}}
    @if ($confirmedOrderReference)
        <div class="fixed inset-0 z-50 flex items-center justify-center bg-black/60 backdrop-blur-xs p-4">
            <div class="bg-white rounded-3xl max-w-md w-full p-6 sm:p-8 shadow-2xl border-2 border-brand-yellow text-center space-y-4">
                <div class="w-16 h-16 mx-auto rounded-full bg-emerald-100 text-emerald-700 flex items-center justify-center">
                    <svg class="w-9 h-9" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7"/>
                    </svg>
                </div>
                <h3 class="text-2xl font-black text-brand-brown">تم استلام طلبك بنجاح!</h3>
                <p class="text-sm text-brand-brown-dark/80">شكراً لاختيارك {{ config('restaurant.name') }} — {{ config('restaurant.slogan') }}</p>

                <div class="bg-brand-sand rounded-2xl p-4 space-y-2 text-sm border border-brand-brown/10">
                    <div class="flex items-center justify-between">
                        <span class="font-bold text-brand-brown-dark/75">رقم مرجع الطلب:</span>
                        <span class="font-black text-brand-brown text-base select-all" dir="ltr">{{ $confirmedOrderReference }}</span>
                    </div>
                    <div class="flex items-center justify-between">
                        <span class="font-bold text-brand-brown-dark/75">الإجمالي النهائي:</span>
                        <span class="font-black text-brand-brown">{{ $confirmedOrderTotal }} ج.م</span>
                    </div>
                </div>

                <div class="flex flex-col sm:flex-row gap-2.5 pt-2">
                    <a href="{{ route('orders.track') }}"
                       class="flex-1 inline-flex items-center justify-center bg-brand-brown hover:bg-brand-brown-dark text-brand-yellow font-black py-3 px-4 rounded-xl text-sm transition-colors">
                        تتبع الطلب الآن
                    </a>
                    <button type="button"
                            wire:click="$set('confirmedOrderReference', null)"
                            class="flex-1 inline-flex items-center justify-center bg-brand-yellow hover:bg-brand-yellow-dark text-brand-brown font-extrabold py-3 px-4 rounded-xl text-sm transition-colors cursor-pointer">
                        إغلاق
                    </button>
                </div>
            </div>
        </div>
    @endif

    {{-- Slide-out Cart Drawer --}}
    @if ($isOpen)
        <div class="fixed inset-0 z-50 flex justify-start"
             x-data
             x-init="window.AbuYazanMotion?.animateDrawerOpen($refs.cartPanel, $refs.cartBackdrop)">
            <div x-ref="cartBackdrop"
                 wire:click="closeCart"
                 class="fixed inset-0 bg-black/55 backdrop-blur-xs cursor-pointer"></div>

            <aside x-ref="cartPanel"
                   class="relative z-10 w-full max-w-md bg-white h-full shadow-2xl flex flex-col justify-between border-l-4 border-brand-yellow">
                {{-- Header --}}
                <div class="p-4 sm:p-5 bg-brand-brown text-white flex items-center justify-between border-b border-brand-yellow/25">
                    <div>
                        <h2 class="text-lg sm:text-xl font-black text-brand-yellow">سلة الطلبات</h2>
                        <p class="text-xs text-amber-100/80">{{ count($items) }} نوع / إجمالي {{ collect($items)->sum('quantity') }} قطعة</p>
                    </div>
                    <button type="button"
                            wire:click="closeCart"
                            aria-label="إغلاق السلة"
                            class="p-2 rounded-xl bg-brand-brown-dark hover:bg-brand-yellow hover:text-brand-brown text-brand-yellow transition-colors cursor-pointer">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2.4" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12"/>
                        </svg>
                    </button>
                </div>

                {{-- Body --}}
                <div class="flex-1 overflow-y-auto p-4 sm:p-5 space-y-4">
                    @if ($cartError)
                        <div class="p-3 rounded-xl bg-rose-50 border border-rose-200 text-rose-800 text-xs sm:text-sm font-bold">
                            {{ $cartError }}
                        </div>
                    @endif

                    @if (! $showCheckout)
                        @forelse ($items as $item)
                            <div wire:key="cart-{{ $item['key'] }}"
                                 class="flex items-center justify-between gap-3 bg-brand-cream p-3 rounded-2xl border border-brand-brown/10">
                                <div class="min-w-0 flex-1">
                                    <h4 class="font-black text-sm sm:text-base text-brand-brown truncate">{{ $item['name'] }}</h4>
                                    @if (! empty($item['variant_name']))
                                        <p class="text-xs font-bold text-brand-brown-dark/75">{{ $item['variant_name'] }}</p>
                                    @endif
                                    <p class="text-xs sm:text-sm font-extrabold text-brand-brown mt-1">
                                        {{ number_format((float) $item['price'] * (int) $item['quantity'], 2) }} ج.م
                                        <span class="text-[11px] font-semibold text-brand-brown-dark/60">({{ number_format((float) $item['price'], 0) }} ج.م للواحد)</span>
                                    </p>
                                </div>

                                <div class="flex items-center gap-1.5 shrink-0">
                                    <button type="button"
                                            wire:click="decrementItem('{{ $item['key'] }}')"
                                            class="w-8 h-8 rounded-lg bg-white border border-brand-brown/20 font-black text-brand-brown hover:bg-brand-yellow transition-colors cursor-pointer">-</button>
                                    <span class="w-7 text-center font-black text-sm text-brand-brown">{{ $item['quantity'] }}</span>
                                    <button type="button"
                                            wire:click="incrementItem('{{ $item['key'] }}')"
                                            class="w-8 h-8 rounded-lg bg-white border border-brand-brown/20 font-black text-brand-brown hover:bg-brand-yellow transition-colors cursor-pointer">+</button>
                                    <button type="button"
                                            wire:click="removeItem('{{ $item['key'] }}')"
                                            aria-label="حذف الصنف"
                                            class="w-8 h-8 rounded-lg text-rose-600 hover:bg-rose-50 flex items-center justify-center transition-colors cursor-pointer">
                                        <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2.2" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/>
                                        </svg>
                                    </button>
                                </div>
                            </div>
                        @empty
                            <div class="text-center py-14 space-y-2">
                                <p class="text-base font-extrabold text-brand-brown">سلتك فارغة حالياً</p>
                                <p class="text-xs sm:text-sm text-brand-brown-dark/70">اختر الأصناف والمقاسات من القائمة للبدء.</p>
                            </div>
                        @endforelse
                    @else
                        {{-- Checkout Form --}}
                        <form wire:submit="submitOrder" id="checkout-form" class="space-y-4">
                            <div class="flex items-center justify-between">
                                <h3 class="text-base font-black text-brand-brown">بيانات إتمام الطلب</h3>
                                <button type="button"
                                        wire:click="toggleCheckout"
                                        class="text-xs font-extrabold text-brand-brown underline hover:text-brand-brown-dark cursor-pointer">
                                    العودة للسلة
                                </button>
                            </div>

                            <div>
                                <label class="block text-xs font-extrabold text-brand-brown mb-1">الاسم *</label>
                                <input type="text"
                                       wire:model="customer_name"
                                       placeholder="اكتب اسمك الكامل"
                                       class="w-full rounded-xl border border-brand-brown/25 bg-brand-cream px-3.5 py-2.5 text-sm font-semibold focus:outline-none focus:border-brand-brown">
                                @error('customer_name') <p class="text-xs text-rose-600 font-bold mt-1">{{ $message }}</p> @enderror
                            </div>

                            <div>
                                <label class="block text-xs font-extrabold text-brand-brown mb-1">رقم الهاتف *</label>
                                <input type="tel"
                                       wire:model="customer_phone"
                                       placeholder="01xxxxxxxxx"
                                       class="w-full rounded-xl border border-brand-brown/25 bg-brand-cream px-3.5 py-2.5 text-sm font-semibold focus:outline-none focus:border-brand-brown">
                                @error('customer_phone') <p class="text-xs text-rose-600 font-bold mt-1">{{ $message }}</p> @enderror
                            </div>

                            <div>
                                <label class="block text-xs font-extrabold text-brand-brown mb-1">نوع الطلب *</label>
                                <div class="grid grid-cols-1 sm:grid-cols-3 gap-2">
                                    @foreach (config('restaurant.order_types') as $typeKey => $typeLabel)
                                        <label class="flex items-center gap-2 p-2.5 rounded-xl border cursor-pointer text-xs font-extrabold transition-colors
                                            {{ $order_type === $typeKey ? 'bg-brand-yellow/25 border-brand-brown text-brand-brown' : 'bg-white border-brand-brown/15 text-brand-brown-dark' }}">
                                            <input type="radio" wire:model.live="order_type" value="{{ $typeKey }}" class="accent-brand-brown">
                                            <span>{{ $typeLabel }}</span>
                                        </label>
                                    @endforeach
                                </div>
                            </div>

                            @if ($order_type === 'delivery')
                                <div>
                                    <label class="block text-xs font-extrabold text-brand-brown mb-1">عنوان التوصيل *</label>
                                    <textarea wire:model="delivery_address"
                                              rows="2"
                                              placeholder="الشارع، رقم المبنى، الدور، وأقرب علامة مميزة"
                                              class="w-full rounded-xl border border-brand-brown/25 bg-brand-cream px-3.5 py-2 text-sm font-semibold focus:outline-none focus:border-brand-brown"></textarea>
                                    @error('delivery_address') <p class="text-xs text-rose-600 font-bold mt-1">{{ $message }}</p> @enderror
                                </div>
                            @endif

                            <div>
                                <label class="block text-xs font-extrabold text-brand-brown mb-1">ملاحظات الطلب</label>
                                <textarea wire:model="notes"
                                          rows="2"
                                          placeholder="أي ملاحظات إضافية للتحضير..."
                                          class="w-full rounded-xl border border-brand-brown/25 bg-brand-cream px-3.5 py-2 text-sm font-semibold focus:outline-none focus:border-brand-brown"></textarea>
                            </div>

                            <div class="bg-brand-sand rounded-xl p-3 flex items-center justify-between text-xs font-extrabold text-brand-brown">
                                <span>طريقة الدفع:</span>
                                <span>نقداً (Cash)</span>
                            </div>
                        </form>
                    @endif
                </div>

                {{-- Footer Summary --}}
                <div class="p-4 sm:p-5 bg-brand-cream border-t border-brand-brown/15 space-y-3">
                    <div class="space-y-1.5 text-xs sm:text-sm font-bold text-brand-brown-dark/85">
                        <div class="flex justify-between">
                            <span>المجموع الفرعي:</span>
                            <span>{{ number_format($this->subtotal, 2) }} ج.م</span>
                        </div>
                        @if ($this->deliveryFee > 0)
                            <div class="flex justify-between">
                                <span>رسوم التوصيل:</span>
                                <span>{{ number_format($this->deliveryFee, 2) }} ج.م</span>
                            </div>
                        @endif
                        @if ($this->discount > 0)
                            <div class="flex justify-between text-emerald-700">
                                <span>الخصم:</span>
                                <span>- {{ number_format($this->discount, 2) }} ج.م</span>
                            </div>
                        @endif
                        <div class="flex justify-between text-base sm:text-lg font-black text-brand-brown pt-2 border-t border-brand-brown/10">
                            <span>الإجمالي النهائي:</span>
                            <span>{{ number_format($this->finalTotal, 2) }} ج.م</span>
                        </div>
                    </div>

                    @if (! empty($items))
                        @if (! $showCheckout)
                            <button type="button"
                                    wire:click="toggleCheckout"
                                    class="w-full bg-brand-yellow hover:bg-brand-yellow-dark text-brand-brown font-black py-3.5 rounded-2xl text-sm sm:text-base transition-all cursor-pointer shadow-sm active:scale-[0.99]">
                                متابعة لإتمام الطلب
                            </button>
                        @else
                            <button type="submit"
                                    form="checkout-form"
                                    wire:loading.attr="disabled"
                                    class="w-full bg-brand-brown hover:bg-brand-brown-dark text-brand-yellow font-black py-3.5 rounded-2xl text-sm sm:text-base transition-all cursor-pointer shadow-sm disabled:opacity-60">
                                <span wire:loading.remove wire:target="submitOrder">تأكيد وإرسال الطلب</span>
                                <span wire:loading wire:target="submitOrder">جاري تسجيل الطلب...</span>
                            </button>
                        @endif
                    @endif
                </div>
            </aside>
        </div>
    @endif
</div>