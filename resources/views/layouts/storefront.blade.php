<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $title ?? config('restaurant.name') . ' - ' . config('restaurant.slogan') }}</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Cairo:wght@400;600;700;800;900&family=Tajawal:wght@400;500;700;800&display=swap" rel="stylesheet">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    @livewireStyles
</head>
<body class="bg-brand-cream text-brand-brown antialiased selection:bg-brand-yellow selection:text-brand-brown overflow-x-hidden">
    <div x-data="{ mobileMenuOpen: false, cartCount: 0 }"
         @cart-updated.window="cartCount = $event.detail.count"
         class="min-h-screen flex flex-col">

        <header class="sticky top-0 z-40 bg-brand-brown/95 backdrop-blur-md border-b border-brand-yellow/25 text-white shadow-md">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
                <div class="flex items-center justify-between h-16 sm:h-20 gap-3">
                    <a href="{{ route('home') }}#hero" class="flex items-center gap-3 shrink-0 group">
                        <img src="{{ asset('images/abuyaznlogo.png') }}"
                             alt="{{ config('restaurant.name') }}"
                             class="w-11 h-11 sm:w-12 sm:h-12 rounded-xl object-cover border-2 border-brand-yellow bg-brand-yellow transition-transform duration-300 group-hover:scale-105"
                             onerror="this.style.display='none'">
                        <div class="leading-tight">
                            <span class="block text-base sm:text-lg lg:text-xl font-extrabold text-brand-yellow">{{ config('restaurant.name') }}</span>
                            <span class="hidden sm:block text-xs text-amber-100/85">{{ config('restaurant.slogan') }}</span>
                        </div>
                    </a>

                    <nav class="hidden md:flex items-center gap-6 lg:gap-8 text-sm lg:text-base font-bold">
                        <a href="{{ route('home') }}#hero" class="hover:text-brand-yellow transition-colors py-1">الرئيسية</a>
                        <a href="{{ route('home') }}#menu" class="hover:text-brand-yellow transition-colors py-1">القائمة</a>
                        <a href="{{ route('home') }}#about" class="hover:text-brand-yellow transition-colors py-1">عن المطعم</a>
                        <a href="{{ route('orders.track') }}" class="hover:text-brand-yellow transition-colors py-1">تتبع طلبك</a>
                        <a href="{{ route('home') }}#contact" class="hover:text-brand-yellow transition-colors py-1">تواصل معنا</a>
                    </nav>

                    <div class="flex items-center gap-2 sm:gap-3">
                        <button type="button"
                                @click="$dispatch('open-cart')"
                                aria-label="سلة المشتريات"
                                class="relative inline-flex items-center justify-center gap-2 bg-brand-yellow hover:bg-brand-yellow-dark text-brand-brown font-extrabold px-3.5 sm:px-4 py-2.5 rounded-xl text-sm transition-all cursor-pointer shadow-sm active:scale-95">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2.2" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M3 3h2l.4 2M7 13h10l4-8H5.4M7 13L5.4 5M7 13l-2.293 2.293c-.63.63-.184 1.707.707 1.707H17m0 0a2 2 0 100 4 2 2 0 000-4zm-8 2a2 2 0 11-4 0 2 2 0 014 0z"/>
                            </svg>
                            <span class="hidden sm:inline">السلة</span>
                            <span x-text="cartCount"
                                  class="inline-flex items-center justify-center min-w-5 h-5 px-1.5 rounded-full bg-brand-brown text-brand-yellow text-xs font-black">0</span>
                        </button>

                        <button type="button"
                                @click="mobileMenuOpen = !mobileMenuOpen"
                                aria-label="القائمة الجانبية"
                                class="md:hidden inline-flex items-center justify-center p-2.5 rounded-xl border border-brand-yellow/30 text-brand-yellow hover:bg-brand-brown-dark transition-colors cursor-pointer">
                            <svg x-show="!mobileMenuOpen" class="w-6 h-6" fill="none" stroke="currentColor" stroke-width="2.2" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M4 6h16M4 12h16M4 18h16"/>
                            </svg>
                            <svg x-show="mobileMenuOpen" x-cloak class="w-6 h-6" fill="none" stroke="currentColor" stroke-width="2.2" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12"/>
                            </svg>
                        </button>
                    </div>
                </div>
            </div>

            <div x-show="mobileMenuOpen"
                 x-cloak
                 x-transition
                 class="md:hidden bg-brand-brown-dark border-t border-brand-yellow/20 px-4 py-4 space-y-2 text-base font-bold">
                <a href="{{ route('home') }}#hero" @click="mobileMenuOpen = false" class="block py-2.5 px-3 rounded-lg hover:bg-brand-brown hover:text-brand-yellow">الرئيسية</a>
                <a href="{{ route('home') }}#menu" @click="mobileMenuOpen = false" class="block py-2.5 px-3 rounded-lg hover:bg-brand-brown hover:text-brand-yellow">القائمة</a>
                <a href="{{ route('home') }}#about" @click="mobileMenuOpen = false" class="block py-2.5 px-3 rounded-lg hover:bg-brand-brown hover:text-brand-yellow">عن المطعم</a>
                <a href="{{ route('orders.track') }}" @click="mobileMenuOpen = false" class="block py-2.5 px-3 rounded-lg hover:bg-brand-brown hover:text-brand-yellow">تتبع طلبك</a>
                <a href="{{ route('home') }}#contact" @click="mobileMenuOpen = false" class="block py-2.5 px-3 rounded-lg hover:bg-brand-brown hover:text-brand-yellow">تواصل معنا</a>
            </div>
        </header>

        <main class="flex-1">
            {{ $slot }}
        </main>

        @livewire('storefront.cart-checkout')

        <footer id="contact" class="bg-brand-brown text-amber-50 border-t-4 border-brand-yellow mt-16">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-12">
                <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8 items-start">
                    <div class="space-y-3">
                        <div class="flex items-center gap-3">
                            <img src="{{ asset('images/abuyaznlogo.png') }}"
                                 alt="{{ config('restaurant.name') }}"
                                 class="w-12 h-12 rounded-xl object-cover bg-brand-yellow p-0.5"
                                 onerror="this.style.display='none'">
                            <div>
                                <h3 class="text-xl font-black text-brand-yellow">{{ config('restaurant.name') }}</h3>
                                <p class="text-sm text-amber-100/90 font-semibold">{{ config('restaurant.slogan') }}</p>
                            </div>
                        </div>
                        <p class="text-sm text-amber-100/75 leading-relaxed">
                            نكهات شرقية وسريعة محضرة يومياً بعناية لتقديم تجربة طعام مميزة وسريعة للجميع.
                        </p>
                    </div>

                    <div class="space-y-3">
                        <h4 class="text-base font-extrabold text-brand-yellow">أرقام التواصل المباشر</h4>
                        <div class="flex flex-col sm:flex-row md:flex-col gap-2.5">
                            @foreach (config('restaurant.phones') as $phone)
                                <a href="tel:{{ $phone }}"
                                   dir="ltr"
                                   class="inline-flex items-center justify-between bg-brand-brown-dark hover:bg-brand-yellow hover:text-brand-brown text-white border border-brand-yellow/30 rounded-xl px-4 py-2.5 font-bold transition-colors text-sm sm:text-base">
                                    <span>اتصال مباشر</span>
                                    <span class="font-black tracking-wide">{{ $phone }}</span>
                                </a>
                            @endforeach
                        </div>
                    </div>

                    <div class="space-y-3">
                        <h4 class="text-base font-extrabold text-brand-yellow">روابط سريعة</h4>
                        <ul class="space-y-2 text-sm font-semibold text-amber-100/85">
                            <li><a href="{{ route('home') }}#menu" class="hover:text-brand-yellow transition-colors">استعراض القائمة والطلب</a></li>
                            <li><a href="{{ route('orders.track') }}" class="hover:text-brand-yellow transition-colors">تتبع حالة الطلب</a></li>
                            <li><a href="{{ route('home') }}#about" class="hover:text-brand-yellow transition-colors">عن مطعم أبو يزن</a></li>
                        </ul>
                    </div>
                </div>

                <div class="border-t border-amber-100/15 mt-10 pt-6 text-center text-xs sm:text-sm text-amber-100/70">
                    © {{ date('Y') }} {{ config('restaurant.name') }} — {{ config('restaurant.slogan') }}
                </div>
            </div>
        </footer>
    </div>

    @livewireScripts
</body>
</html>
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <title>{{ $title ?? (config('restaurant.name') . ' — ' . config('restaurant.slogan')) }}</title>

    
    <link rel="icon" type="image/png" sizes="32x32" href="{{ asset('images/abuyaznlogo.png') }}">
    <link rel="icon" type="image/png" sizes="192x192" href="{{ asset('images/abuyaznlogo.png') }}">
    <link rel="apple-touch-icon" href="{{ asset('images/abuyaznlogo.png') }}">

    
    <meta property="og:type" content="website">
    <meta property="og:locale" content="ar_AR">
    <meta property="og:url" content="{{ url()->current() }}">
    <meta property="og:title" content="{{ $title ?? (config('restaurant.name') . ' — ' . config('restaurant.slogan')) }}">
    <meta property="og:description" content="سندوتشات سورية وفرنساوي، شاورما، برجر ستريبس، ماريا، فطائر عسل، وإضافات ومشروبات طازجة — اطلب أونلاين بسهولة أو تواصل معنا مباشرة.">
    <meta property="og:image" content="{{ asset('images/abuyaznlogo.png') }}">
    <meta property="og:image:secure_url" content="{{ asset('images/abuyaznlogo.png') }}">
    <meta property="og:image:type" content="image/png">
    <meta property="og:image:alt" content="شعار {{ config('restaurant.name') }}">

    <meta name="twitter:card" content="summary_large_image">
    <meta name="twitter:title" content="{{ $title ?? (config('restaurant.name') . ' — ' . config('restaurant.slogan')) }}">
    <meta name="twitter:description" content="سندوتشات سورية وفرنساوي، شاورما، برجر ستريبس، ماريا، فطائر عسل، وإضافات ومشروبات طازجة.">
    <meta name="twitter:image" content="{{ asset('images/abuyaznlogo.png') }}">

    @vite(['resources/css/app.css', 'resources/js/app.js'])
    @livewireStyles
</head>