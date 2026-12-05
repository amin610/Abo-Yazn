<div class="space-y-6">
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
        <div>
            <h1 class="text-2xl sm:text-3xl font-black text-brand-brown">إدارة الطلبات</h1>
            <p class="text-xs sm:text-sm text-brand-brown-dark/75 font-bold">متابعة طلبات العملاء والطلبات الداخلية وتحديث حالاتها.</p>
        </div>
        <a href="{{ route('staff.orders.create') }}"
           class="inline-flex items-center justify-center gap-2 bg-brand-yellow hover:bg-brand-yellow-dark text-brand-brown font-black px-5 py-3 rounded-2xl text-xs sm:text-sm shadow-sm transition-colors">
            <span>+ إنشاء طلب داخلي</span>
        </a>
    </div>

    @if ($feedbackMessage)
        <div class="p-3.5 rounded-2xl bg-emerald-50 border border-emerald-200 text-emerald-800 text-xs sm:text-sm font-extrabold">
            {{ $feedbackMessage }}
        </div>
    @endif

    @if ($errorMessage)
        <div class="p-3.5 rounded-2xl bg-rose-50 border border-rose-200 text-rose-800 text-xs sm:text-sm font-extrabold">
            {{ $errorMessage }}
        </div>
    @endif

    {{-- Filters --}}
    <div class="bg-white rounded-3xl p-4 sm:p-5 border border-brand-brown/10 shadow-xs grid grid-cols-1 sm:grid-cols-3 gap-3 sm:gap-4">
        <input type="text"
               wire:model.live.debounce.300ms="search"
               placeholder="بحث برقم المرجع أو اسم/هاتف العميل..."
               class="rounded-xl border border-brand-brown/20 bg-brand-cream px-4 py-2.5 text-sm font-semibold focus:outline-none focus:border-brand-brown">

        <select wire:model.live="statusFilter"
                class="rounded-xl border border-brand-brown/20 bg-brand-cream px-4 py-2.5 text-sm font-bold focus:outline-none focus:border-brand-brown">
            <option value="">كل الحالات</option>
            @foreach (config('restaurant.statuses', []) as $key => $label)
                <option value="{{ $key }}">{{ $label }}</option>
            @endforeach
        </select>

        <select wire:model.live="typeFilter"
                class="rounded-xl border border-brand-brown/20 bg-brand-cream px-4 py-2.5 text-sm font-bold focus:outline-none focus:border-brand-brown">
            <option value="">كل أنواع الطلبات</option>
            @foreach (config('restaurant.order_types', []) as $key => $label)
                <option value="{{ $key }}">{{ $label }}</option>
            @endforeach
        </select>
    </div>

    {{-- Orders List (Responsive Cards on Mobile + Table on Desktop) --}}
    <div class="bg-white rounded-3xl border border-brand-brown/10 shadow-xs overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-right border-collapse">
                <thead>
                    <tr class="bg-brand-sand text-brand-brown text-xs font-black border-b border-brand-brown/10">
                        <th class="py-3.5 px-4">المرجع</th>
                        <th class="py-3.5 px-4">العميل / المصدر</th>
                        <th class="py-3.5 px-4">النوع</th>
                        <th class="py-3.5 px-4">الإجمالي</th>
                        <th class="py-3.5 px-4">الحالة</th>
                        <th class="py-3.5 px-4">إجراءات</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-brand-brown/10 text-xs sm:text-sm">
                    @forelse ($orders as $order)
                        <tr wire:key="order-row-{{ $order->id }}" class="hover:bg-brand-cream/60 transition-colors">
                            <td class="py-3.5 px-4 font-black text-brand-brown whitespace-nowrap" dir="ltr">
                                {{ $order->order_reference }}
                            </td>
                            <td class="py-3.5 px-4">
                                <div class="font-extrabold text-brand-brown">{{ $order->customer?->name ?? 'عميل' }}</div>
                                <div class="text-[11px] text-brand-brown-dark/70 font-bold">
                                    {{ $order->customer?->phone }} • {{ $order->order_source === 'internal' ? 'داخلي' : 'أونلاين' }}
                                </div>
                            </td>
                            <td class="py-3.5 px-4 font-bold whitespace-nowrap">
                                {{ config('restaurant.order_types')[$order->order_type] ?? $order->order_type }}
                            </td>
                            <td class="py-3.5 px-4 font-black text-brand-brown whitespace-nowrap">
                                {{ number_format((float) $order->total, 2) }} ج.م
                            </td>
                            <td class="py-3.5 px-4 whitespace-nowrap">
                                <select aria-label="تغيير حالة الطلب"
                                        wire:change="updateOrderStatus({{ $order->id }}, $event.target.value)"
                                        class="rounded-xl border border-brand-brown/20 bg-brand-cream px-2.5 py-1.5 text-xs font-extrabold text-brand-brown cursor-pointer">
                                    @foreach (config('restaurant.statuses', []) as $stKey => $stLabel)
                                        <option value="{{ $stKey }}" @selected($order->status === $stKey)>{{ $stLabel }}</option>
                                    @endforeach
                                </select>
                            </td>
                            <td class="py-3.5 px-4 whitespace-nowrap">
                                <button type="button"
                                        wire:click="selectOrder({{ $order->id }})"
                                        class="bg-brand-brown hover:bg-brand-brown-dark text-brand-yellow font-extrabold px-3 py-1.5 rounded-xl text-xs cursor-pointer">
                                    التفاصيل
                                </button>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="py-10 text-center text-sm font-bold text-brand-brown-dark/70">
                                لا توجد طلبات مطابقة للبحث أو الفلترة الحالية.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div class="p-4 border-t border-brand-brown/10">
            {{ $orders->links() }}
        </div>
    </div>

    {{-- Order Details Modal --}}
    @if ($selectedOrder)
        <div class="fixed inset-0 z-50 flex items-center justify-center bg-black/55 p-4">
            <div class="bg-white rounded-3xl max-w-lg w-full p-6 shadow-2xl border-2 border-brand-yellow space-y-4">
                <div class="flex items-center justify-between border-b border-brand-brown/10 pb-3">
                    <div>
                        <h3 class="text-lg font-black text-brand-brown">تفاصيل الطلب</h3>
                        <p class="text-xs font-extrabold text-brand-brown-dark/70" dir="ltr">{{ $selectedOrder->order_reference }}</p>
                    </div>
                    <button type="button" wire:click="closeOrderDetails" class="px-3 py-1.5 rounded-xl bg-brand-sand text-brand-brown font-black text-xs cursor-pointer">
                        إغلاق
                    </button>
                </div>

                <div class="space-y-1.5 text-xs sm:text-sm font-bold">
                    <p><span class="text-brand-brown-dark/70">العميل:</span> {{ $selectedOrder->customer?->name }} ({{ $selectedOrder->customer?->phone }})</p>
                    @if ($selectedOrder->delivery_address)
                        <p><span class="text-brand-brown-dark/70">العنوان:</span> {{ $selectedOrder->delivery_address }}</p>
                    @endif
                    @if ($selectedOrder->notes)
                        <p><span class="text-brand-brown-dark/70">ملاحظات:</span> {{ $selectedOrder->notes }}</p>
                    @endif
                </div>

                <div class="divide-y divide-brand-brown/10 bg-brand-cream rounded-2xl p-3 border border-brand-brown/10 text-xs sm:text-sm">
                    @foreach ($selectedOrder->items as $item)
                        <div class="py-2 flex items-center justify-between gap-2">
                            <div>
                                <span class="font-black text-brand-brown">{{ $item->product_name }}</span>
                                @if ($item->variant_name)
                                    <span class="font-bold text-brand-brown-dark/75">({{ $item->variant_name }})</span>
                                @endif
                                <span class="font-bold text-brand-brown-dark/70">× {{ $item->quantity }}</span>
                            </div>
                            <span class="font-black text-brand-brown">{{ number_format((float) $item->line_total, 2) }} ج.م</span>
                        </div>
                    @endforeach
                </div>

                <div class="space-y-1 text-xs sm:text-sm font-extrabold border-t border-brand-brown/10 pt-3">
                    <div class="flex justify-between"><span>المجموع الفرعي:</span><span>{{ number_format((float) $selectedOrder->subtotal, 2) }} ج.م</span></div>
                    <div class="flex justify-between"><span>رسوم التوصيل:</span><span>{{ number_format((float) $selectedOrder->delivery_fee, 2) }} ج.م</span></div>
                    <div class="flex justify-between text-base font-black text-brand-brown pt-1"><span>الإجمالي النهائي:</span><span>{{ number_format((float) $selectedOrder->total, 2) }} ج.م</span></div>
                </div>
            </div>
        </div>
    @endif
</div>