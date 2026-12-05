<div x-data x-on:menu-category-changed.window="window.dispatchEvent(new CustomEvent('abuyazan:menu-updated'))">
    {{-- Category Tabs --}}
    <div class="flex items-center gap-2 sm:gap-3 overflow-x-auto pb-3 mb-8 justify-start sm:justify-center">
        @foreach ($categories as $category)
            @php $isActive = $activeCategoryId === $category->id; @endphp
            <button type="button"
                    wire:click="selectCategory({{ $category->id }})"
                    class="shrink-0 px-4 sm:px-6 py-2.5 sm:py-3 rounded-2xl text-xs sm:text-sm md:text-base font-extrabold transition-all cursor-pointer border
                    {{ $isActive
                        ? 'bg-brand-brown text-brand-yellow border-brand-brown shadow-md'
                        : 'bg-white text-brand-brown border-brand-brown/15 hover:border-brand-yellow hover:bg-brand-yellow/15' }}">
                {{ $category->name }}
            </button>
        @endforeach
    </div>

    {{-- Products Grid --}}
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4 gap-5 sm:gap-6">
        @forelse ($products as $product)
            @php
                $availableVariants = $product->variants->where('is_available', true)->values();
                $hasVariants = $availableVariants->isNotEmpty();
                $chosenVariantId = $selectedVariants[$product->id] ?? ($availableVariants->first()->id ?? null);
                $selectedVariant = $hasVariants
                    ? ($availableVariants->firstWhere('id', $chosenVariantId) ?? $availableVariants->first())
                    : null;
                $displayedPrice = $hasVariants
                    ? (float) ($selectedVariant?->price ?? 0)
                    : (float) ($product->base_price ?? 0);
                $canOrder = $product->is_available && ($hasVariants || $product->base_price !== null);
            @endphp

            <article data-gsap-card
                     wire:key="product-{{ $product->id }}"
                     class="bg-white rounded-3xl border border-brand-brown/10 shadow-sm hover:shadow-xl hover:-translate-y-1 transition-all duration-300 flex flex-col justify-between overflow-hidden">
                <div>
                    <div class="relative h-48 sm:h-52 bg-brand-sand overflow-hidden">
                        @if ($product->image)
                            <img src="{{ asset($product->image) }}"
                                 alt="{{ $product->name }}"
                                 loading="lazy"
                                 class="w-full h-full object-cover transition-transform duration-500 hover:scale-105"
                                 onerror="this.src='{{ asset('images/abuyaznlogo.png') }}'">
                        @else
                            <div class="w-full h-full flex flex-col items-center justify-center p-4 bg-gradient-to-b from-brand-sand to-amber-100/60 text-brand-brown">
                                <img src="{{ asset('images/abuyaznlogo.png') }}"
                                     alt="{{ $product->name }}"
                                     class="w-20 h-20 object-contain opacity-85"
                                     onerror="this.style.display='none'">
                                <span class="mt-2 text-xs font-bold text-brand-brown-dark/70">{{ $product->category?->name }}</span>
                            </div>
                        @endif

                        <span class="absolute top-3 right-3 px-3 py-1 rounded-full text-xs font-extrabold
                            {{ $canOrder
                                ? 'bg-emerald-100 text-emerald-900 border border-emerald-300'
                                : 'bg-rose-100 text-rose-900 border border-rose-300' }}">
                            {{ $canOrder ? 'متاح' : 'غير متاح حالياً' }}
                        </span>
                    </div>

                    <div class="p-4 sm:p-5 space-y-3">
                        <div class="flex items-start justify-between gap-2">
                            <h3 class="text-lg sm:text-xl font-black text-brand-brown leading-snug">
                                {{ $product->name }}
                            </h3>
                        </div>

                        @if ($product->description)
                            <p class="text-xs sm:text-sm text-brand-brown-dark/75 leading-relaxed">
                                {{ $product->description }}
                            </p>
                        @endif

                        @if ($hasVariants)
                            <div class="pt-1 space-y-2">
                                <label class="block text-xs font-extrabold text-brand-brown-dark/80">
                                    اختر المقاس / الخيار:
                                </label>
                                <div class="flex flex-wrap gap-1.5">
                                    @foreach ($availableVariants as $variant)
                                        @php $isSelected = $selectedVariant && $selectedVariant->id === $variant->id; @endphp
                                        <button type="button"
                                                wire:click="selectVariant({{ $product->id }}, {{ $variant->id }})"
                                                class="px-2.5 py-1.5 rounded-xl text-xs font-extrabold border transition-all cursor-pointer
                                                {{ $isSelected
                                                    ? 'bg-brand-yellow text-brand-brown border-brand-brown shadow-xs'
                                                    : 'bg-brand-cream text-brand-brown-dark border-brand-brown/15 hover:border-brand-yellow' }}">
                                            {{ $variant->name }}
                                        </button>
                                    @endforeach
                                </div>
                                @if ($selectedVariant)
                                    <p class="text-xs font-bold text-brand-brown-dark/70">
                                        المحدد: <span class="text-brand-brown font-extrabold">{{ $selectedVariant->name }}</span>
                                    </p>
                                @endif
                            </div>
                        @endif
                    </div>
                </div>

                <div class="p-4 sm:p-5 pt-0 mt-auto border-t border-brand-brown/5">
                    <div class="flex items-center justify-between gap-3 pt-3.5">
                        <div>
                            <span class="block text-[11px] font-bold text-brand-brown-dark/65">السعر</span>
                            <span class="text-lg sm:text-xl font-black text-brand-brown">
                                {{ number_format($displayedPrice, 0) }} <span class="text-xs sm:text-sm font-extrabold">ج.م</span>
                            </span>
                        </div>

                        <button type="button"
                                wire:click="addToCart({{ $product->id }})"
                                @disabled(! $canOrder)
                                class="inline-flex items-center justify-center gap-1.5 px-4 py-2.5 rounded-xl text-xs sm:text-sm font-black transition-all cursor-pointer active:scale-95
                                {{ $canOrder
                                    ? 'bg-brand-brown hover:bg-brand-brown-dark text-brand-yellow shadow-sm'
                                    : 'bg-stone-200 text-stone-500 cursor-not-allowed' }}">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2.4" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M12 4v16m8-8H4"/>
                            </svg>
                            <span>أضف للسلة</span>
                        </button>
                    </div>
                </div>
            </article>
        @empty
            <div class="col-span-full bg-white rounded-3xl p-10 text-center border border-brand-brown/10">
                <p class="text-base font-bold text-brand-brown">لا توجد أصناف في هذا التصنيف حالياً.</p>
            </div>
        @endforelse
    </div>
</div>