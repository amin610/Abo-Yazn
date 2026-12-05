<div class="space-y-6"
     x-data="abuYazanSalesChart(@js([
         'labels' => $summary['chart_labels'],
         'revenues' => $summary['chart_revenues'],
         'orders' => $summary['chart_order_counts'],
     ]))"
     x-init="initChart()"
     @report-chart-updated.window="updateChart($event.detail.data)">

    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
        <div>
            <h1 class="text-2xl sm:text-3xl font-black text-brand-brown">التقارير والإحصائيات</h1>
            <p class="text-xs sm:text-sm font-bold text-brand-brown-dark/75">
                الفترة من <span dir="ltr">{{ $summary['from'] }}</span> إلى <span dir="ltr">{{ $summary['to'] }}</span>
            </p>
        </div>

        <div class="flex flex-wrap items-center gap-2.5">
            <button type="button"
                    wire:click="resetFilters"
                    class="bg-white hover:bg-brand-sand text-brand-brown border border-brand-brown/20 font-extrabold px-4 py-2.5 rounded-xl text-xs sm:text-sm cursor-pointer">
                إعادة ضبط الفلاتر
            </button>

            <button type="button"
                    wire:click="exportCsv"
                    class="bg-brand-yellow hover:bg-brand-yellow-dark text-brand-brown font-black px-4 py-2.5 rounded-xl text-xs sm:text-sm shadow-xs cursor-pointer">
                تصدير CSV
            </button>
        </div>
    </div>

    {{-- Time & Advanced Filters --}}
    <div class="bg-white rounded-3xl p-4 sm:p-5 border border-brand-brown/10 shadow-xs space-y-4">
        <div class="flex flex-wrap items-center gap-2">
            @foreach (['today' => 'اليوم', '7d' => 'آخر 7 أيام', '30d' => 'آخر 30 يوماً', 'custom' => 'فترة مخصصة'] as $pKey => $pLabel)
                <button type="button"
                        wire:click="$set('preset', '{{ $pKey }}')"
                        class="px-3.5 py-2 rounded-xl text-xs font-extrabold border transition-colors cursor-pointer {{ $preset === $pKey ? 'bg-brand-brown text-brand-yellow border-brand-brown' : 'bg-brand-cream text-brand-brown border-brand-brown/15 hover:border-brand-yellow' }}">
                    {{ $pLabel }}
                </button>
            @endforeach
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-6 gap-3">
            <div>
                <label class="block text-[11px] font-extrabold text-brand-brown mb-1">من تاريخ</label>
                <input type="date" wire:model.live="date_from" class="w-full rounded-xl border border-brand-brown/20 bg-brand-cream px-3 py-2 text-xs font-bold">
            </div>

            <div>
                <label class="block text-[11px] font-extrabold text-brand-brown mb-1">إلى تاريخ</label>
                <input type="date" wire:model.live="date_to" class="w-full rounded-xl border border-brand-brown/20 bg-brand-cream px-3 py-2 text-xs font-bold">
            </div>

            <div>
                <label class="block text-[11px] font-extrabold text-brand-brown mb-1">المصدر</label>
                <select wire:model.live="order_source" class="w-full rounded-xl border border-brand-brown/20 bg-brand-cream px-3 py-2 text-xs font-bold">
                    <option value="">الكل</option>
                    <option value="online">أونلاين</option>
                    <option value="internal">داخلي</option>
                </select>
            </div>

            <div>
                <label class="block text-[11px] font-extrabold text-brand-brown mb-1">نوع الطلب</label>
                <select wire:model.live="order_type" class="w-full rounded-xl border border-brand-brown/20 bg-brand-cream px-3 py-2 text-xs font-bold">
                    <option value="">الكل</option>
                    @foreach (config('restaurant.order_types', []) as $tKey => $tLabel)
                        <option value="{{ $tKey }}">{{ $tLabel }}</option>
                    @endforeach
                </select>
            </div>

            <div>
                <label class="block text-[11px] font-extrabold text-brand-brown mb-1">الحالة</label>
                <select wire:model.live="status" class="w-full rounded-xl border border-brand-brown/20 bg-brand-cream px-3 py-2 text-xs font-bold">
                    <option value="">الكل</option>
                    @foreach (config('restaurant.statuses', []) as $sKey => $sLabel)
                        <option value="{{ $sKey }}">{{ $sLabel }}</option>
                    @endforeach
                </select>
            </div>

            <div>
                <label class="block text-[11px] font-extrabold text-brand-brown mb-1">بحث</label>
                <input type="text" wire:model.live.debounce.300ms="search" placeholder="مرجع / اسم / هاتف" class="w-full rounded-xl border border-brand-brown/20 bg-brand-cream px-3 py-2 text-xs font-semibold">
            </div>
        </div>
    </div>

    {{-- KPI Cards --}}
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4 sm:gap-5">
        <div class="bg-brand-brown text-white rounded-3xl p-5 border-b-4 border-brand-yellow shadow-sm">
            <span class="text-xs font-bold text-amber-100/80">إجمالي الإيرادات (غير الملغاة)</span>
            <p class="text-2xl sm:text-3xl font-black text-brand-yellow mt-2">{{ number_format($summary['gross_revenue'], 2) }} <span class="text-sm">ج.م</span></p>
        </div>

        <div class="bg-white rounded-3xl p-5 border border-brand-brown/10 shadow-xs">
            <span class="text-xs font-bold text-brand-brown-dark/70">إجمالي الطلبات</span>
            <p class="text-2xl sm:text-3xl font-black text-brand-brown mt-2">{{ $summary['total_orders'] }}</p>
            <p class="text-[11px] font-bold text-brand-brown-dark/70 mt-1">
                أونلاين: {{ $summary['online_orders'] }} • داخلي: {{ $summary['internal_orders'] }}
            </p>
        </div>

        <div class="bg-white rounded-3xl p-5 border border-brand-brown/10 shadow-xs">
            <span class="text-xs font-bold text-brand-brown-dark/70">متوسط قيمة الطلب</span>
            <p class="text-2xl sm:text-3xl font-black text-brand-brown mt-2">{{ number_format($summary['average_order_value'], 2) }} <span class="text-sm">ج.م</span></p>
        </div>

        <div class="bg-white rounded-3xl p-5 border border-brand-brown/10 shadow-xs">
            <span class="text-xs font-bold text-brand-brown-dark/70">الطلبات المسلمة / الملغاة</span>
            <p class="text-2xl sm:text-3xl font-black text-brand-brown mt-2">
                <span class="text-emerald-700">{{ $summary['delivered_orders'] }}</span>
                <span class="text-brand-brown-dark/40">/</span>
                <span class="text-rose-600">{{ $summary['cancelled_orders'] }}</span>
            </p>
        </div>
    </div>

    {{-- Chart + Top Products --}}
    <div class="grid grid-cols-1 lg:grid-cols-12 gap-6 items-start">
        <div class="lg:col-span-7 bg-white rounded-3xl p-5 sm:p-6 border border-brand-brown/10 shadow-xs space-y-4">
            <h2 class="text-lg font-black text-brand-brown">أداء الإيرادات اليومية</h2>
            <div wire:ignore class="relative h-64 sm:h-72 w-full">
                <canvas x-ref="revenueCanvas"></canvas>
            </div>
        </div>

        <div class="lg:col-span-5 bg-white rounded-3xl p-5 sm:p-6 border border-brand-brown/10 shadow-xs space-y-4">
            <h2 class="text-lg font-black text-brand-brown">الأصناف الأكثر طلباً</h2>
            <div class="divide-y divide-brand-brown/10">
                @forelse ($summary['top_products'] as $top)
                    <div class="py-2.5 flex items-center justify-between gap-3 text-xs sm:text-sm">
                        <div>
                            <span class="font-black text-brand-brown">{{ $top->product_name }}</span>
                            @if ($top->variant_name)
                                <span class="font-bold text-brand-brown-dark/75">({{ $top->variant_name }})</span>
                            @endif
                        </div>
                        <div class="text-left shrink-0">
                            <span class="font-black text-brand-brown">{{ $top->total_qty }} قطعة</span>
                            <span class="block text-[11px] font-bold text-brand-brown-dark/70">{{ number_format((float) $top->total_sales, 2) }} ج.م</span>
                        </div>
                    </div>
                @empty
                    <p class="py-8 text-center text-xs sm:text-sm font-bold text-brand-brown-dark/70">لا توجد بيانات مبيعات ضمن الفترة المختارة.</p>
                @endforelse
            </div>
        </div>
    </div>

    {{-- Filtered Orders Table --}}
    <div class="bg-white rounded-3xl border border-brand-brown/10 shadow-xs overflow-hidden">
        <div class="p-4 sm:p-5 border-b border-brand-brown/10 flex items-center justify-between">
            <h2 class="text-base sm:text-lg font-black text-brand-brown">سجل الطلبات المفلترة</h2>
        </div>

        <div class="overflow-x-auto">
            <table class="w-full text-right border-collapse">
                <thead>
                    <tr class="bg-brand-sand text-brand-brown text-xs font-black border-b border-brand-brown/10">
                        <th class="py-3 px-4">المرجع</th>
                        <th class="py-3 px-4">التاريخ</th>
                        <th class="py-3 px-4">العميل</th>
                        <th class="py-3 px-4">المصدر / النوع</th>
                        <th class="py-3 px-4">الحالة</th>
                        <th class="py-3 px-4">الإجمالي</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-brand-brown/10 text-xs sm:text-sm">
                    @forelse ($orders as $order)
                        <tr>
                            <td class="py-3 px-4 font-black text-brand-brown whitespace-nowrap" dir="ltr">{{ $order->order_reference }}</td>
                            <td class="py-3 px-4 font-bold text-brand-brown-dark/80 whitespace-nowrap">{{ $order->created_at?->format('Y-m-d H:i') }}</td>
                            <td class="py-3 px-4 font-extrabold text-brand-brown">{{ $order->customer?->name ?? 'عميل' }}</td>
                            <td class="py-3 px-4 font-bold whitespace-nowrap">
                                {{ $order->order_source === 'internal' ? 'داخلي' : 'أونلاين' }} • {{ config('restaurant.order_types')[$order->order_type] ?? $order->order_type }}
                            </td>
                            <td class="py-3 px-4 font-extrabold whitespace-nowrap">{{ config('restaurant.statuses')[$order->status] ?? $order->status }}</td>
                            <td class="py-3 px-4 font-black text-brand-brown whitespace-nowrap">{{ number_format((float) $order->total, 2) }} ج.م</td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="py-8 text-center text-sm font-bold text-brand-brown-dark/70">لا توجد طلبات مطابقة للفلاتر المحددة.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div class="p-4 border-t border-brand-brown/10">
            {{ $orders->links() }}
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <script>
        function abuYazanSalesChart(initialData) {
            return {
                chartInstance: null,
                chartData: initialData,
                initChart() {
                    const render = () => {
                        if (!window.Chart || !this.$refs.revenueCanvas) return;
                        if (this.chartInstance) {
                            this.chartInstance.destroy();
                        }
                        this.chartInstance = new window.Chart(this.$refs.revenueCanvas.getContext('2d'), {
                            type: 'bar',
                            data: {
                                labels: this.chartData.labels,
                                datasets: [{
                                    label: 'الإيرادات (ج.م)',
                                    data: this.chartData.revenues,
                                    backgroundColor: '#F4B41A',
                                    borderColor: '#3E1F0D',
                                    borderWidth: 1.5,
                                    borderRadius: 8,
                                }],
                            },
                            options: {
                                responsive: true,
                                maintainAspectRatio: false,
                                plugins: {
                                    legend: {
                                        labels: {
                                            font: { family: 'Cairo', weight: 'bold' },
                                            color: '#3E1F0D',
                                        },
                                    },
                                },
                                scales: {
                                    x: {
                                        ticks: { font: { family: 'Cairo', size: 11 }, color: '#3E1F0D' },
                                    },
                                    y: {
                                        beginAtZero: true,
                                        ticks: { font: { family: 'Cairo', size: 11 }, color: '#3E1F0D' },
                                    },
                                },
                            },
                        });
                    };

                    if (window.Chart) {
                        render();
                    } else {
                        window.addEventListener('load', render, { once: true });
                    }
                },
                updateChart(newData) {
                    this.chartData = newData;
                    if (this.chartInstance) {
                        this.chartInstance.data.labels = newData.labels;
                        this.chartInstance.data.datasets[0].data = newData.revenues;
                        this.chartInstance.update();
                    } else {
                        this.initChart();
                    }
                },
            };
        }
    </script>
</div>