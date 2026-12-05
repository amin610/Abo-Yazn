
<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $title ?? 'إدارة المطعم' }} — {{ config('restaurant.name') }}</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Cairo:wght@400;600;700;800;900&display=swap" rel="stylesheet">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    @livewireStyles
</head>
@if (auth()->user()?->role === 'admin')
    <a href="{{ route('staff.catalog') }}"
       class="px-3 py-2 rounded-xl transition-colors {{ request()->routeIs('staff.catalog') ? 'bg-brand-yellow text-brand-brown' : 'hover:text-brand-yellow' }}">
        المنتجات والمقاسات
    </a>
    <a href="{{ route('staff.reports') }}"
       class="px-3 py-2 rounded-xl transition-colors {{ request()->routeIs('staff.reports') ? 'bg-brand-yellow text-brand-brown' : 'hover:text-brand-yellow' }}">
        التقارير والإحصائيات
    </a>
@endif
<body class="min-h-screen bg-brand-cream text-brand-brown antialiased overflow-x-hidden">
    <div x-data="{ navOpen: false }" class="min-h-screen flex flex-col">
        <header class="sticky top-0 z-40 bg-brand-brown text-white border-b-4 border-brand-yellow shadow-md">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
                <div class="flex items-center justify-between h-16 sm:h-20 gap-3">
                    <div class="flex items-center gap-3 shrink-0">
                        <a href="{{ route('staff.dashboard') }}" class="flex items-center gap-2.5">
                            <img src="{{ asset('images/abuyaznlogo.png') }}"
                                 alt="{{ config('restaurant.name') }}"
                                 class="w-10 h-10 rounded-xl object-contain bg-brand-yellow p-0.5"
                                 onerror="this.style.display='none'">
                            <div class="leading-tight">
                                <span class="block text-sm sm:text-base font-black text-brand-yellow">{{ config('restaurant.name') }}</span>
                                <span class="block text-[11px] text-amber-100/80 font-bold">
                                    {{ auth()->user()?->role === 'admin' ? 'لوحة المدير (Admin)' : 'واجهة الكاشير (Cashier)' }}
                                </span>
                            </div>
                        </a>
                    </div>

                    <nav class="hidden md:flex items-center gap-4 lg:gap-6 text-xs lg:text-sm font-extrabold">
                        <a href="{{ route('staff.dashboard') }}"
                           class="px-3 py-2 rounded-xl transition-colors {{ request()->routeIs('staff.dashboard') ? 'bg-brand-yellow text-brand-brown' : 'hover:text-brand-yellow' }}">
                            إدارة الطلبات
                        </a>
                        <a href="{{ route('staff.orders.create') }}"
                           class="px-3 py-2 rounded-xl transition-colors {{ request()->routeIs('staff.orders.create') ? 'bg-brand-yellow text-brand-brown' : 'hover:text-brand-yellow' }}">
                            طلب داخلي جديد
                        </a>
                        @if (auth()->user()?->role === 'admin')
                            <a href="{{ route('staff.catalog') }}"
                               class="px-3 py-2 rounded-xl transition-colors {{ request()->routeIs('staff.catalog') ? 'bg-brand-yellow text-brand-brown' : 'hover:text-brand-yellow' }}">
                                المنتجات والمقاسات
                            </a>
                        @endif
                    </nav>

                    <div class="flex items-center gap-2 sm:gap-3">
                        <span class="hidden lg:inline text-xs font-bold text-amber-100/90">{{ auth()->user()?->name }}</span>
                        <form method="POST" action="{{ route('staff.logout') }}">
                            @csrf
                            <button type="submit"
                                    class="bg-brand-yellow hover:bg-brand-yellow-dark text-brand-brown font-black text-xs px-3.5 py-2 rounded-xl transition-colors cursor-pointer">
                                خروج
                            </button>
                        </form>
                        <button type="button"
                                @click="navOpen = !navOpen"
                                aria-label="القائمة"
                                class="md:hidden p-2 rounded-xl border border-brand-yellow/30 text-brand-yellow cursor-pointer">
                            <svg class="w-6 h-6" fill="none" stroke="currentColor" stroke-width="2.2" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M4 6h16M4 12h16M4 18h16"/>
                            </svg>
                        </button>
                    </div>
                </div>
            </div>

            <div x-show="navOpen" x-cloak class="md:hidden bg-brand-brown-dark border-t border-brand-yellow/20 px-4 py-3 space-y-1.5 text-sm font-bold">
                <a href="{{ route('staff.dashboard') }}" @click="navOpen = false" class="block py-2 px-3 rounded-lg hover:bg-brand-brown hover:text-brand-yellow">إدارة الطلبات</a>
                <a href="{{ route('staff.orders.create') }}" @click="navOpen = false" class="block py-2 px-3 rounded-lg hover:bg-brand-brown hover:text-brand-yellow">طلب داخلي جديد</a>
                @if (auth()->user()?->role === 'admin')
                    <a href="{{ route('staff.catalog') }}" @click="navOpen = false" class="block py-2 px-3 rounded-lg hover:bg-brand-brown hover:text-brand-yellow">المنتجات والمقاسات</a>
                @endif
            </div>
        </header>

        <main class="flex-1 max-w-7xl w-full mx-auto px-4 sm:px-6 lg:px-8 py-8 sm:py-10">
            {{ $slot }}
        </main>
    </div>

    @livewireScripts
</body>
</html>