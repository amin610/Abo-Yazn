<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $title }} — {{ config('restaurant.name') }}</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Cairo:wght@400;600;700;800;900&display=swap" rel="stylesheet">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="min-h-screen bg-brand-cream text-brand-brown overflow-x-hidden">
    <header class="bg-brand-brown text-white border-b-4 border-brand-yellow">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 h-16 flex items-center justify-between gap-4">
            <div class="flex items-center gap-3">
                <span class="font-black text-base sm:text-lg text-brand-yellow">{{ config('restaurant.name') }}</span>
                <span class="text-xs bg-brand-yellow/20 text-brand-yellow px-2.5 py-1 rounded-full font-extrabold">
                    {{ auth()->user()?->role === 'admin' ? 'مدير (Admin)' : 'كاشير (Cashier)' }}
                </span>
            </div>

            <div class="flex items-center gap-3">
                <span class="hidden sm:inline text-xs font-bold text-amber-100">{{ auth()->user()?->name }}</span>
                <form method="POST" action="{{ route('staff.logout') }}">
                    @csrf
                    <button type="submit" class="bg-brand-yellow hover:bg-brand-yellow-dark text-brand-brown font-black text-xs px-3.5 py-2 rounded-xl cursor-pointer">
                        تسجيل الخروج
                    </button>
                </form>
            </div>
        </div>
    </header>

    <main class="max-w-5xl mx-auto px-4 sm:px-6 py-12 space-y-6">
        <div class="bg-white rounded-3xl p-6 sm:p-8 border border-brand-brown/10 shadow-sm space-y-3">
            <h1 class="text-2xl font-black text-brand-brown">{{ $title }}</h1>
            <p class="text-sm font-bold text-brand-brown-dark/80">{{ $section }}</p>
            <p class="text-xs sm:text-sm text-brand-brown-dark/70">
                تم التحقق من الجلسة والصلاحية بنجاح. سيتم بناء واجهات الإدارة الكاملة والطلبات الداخلية وإدارة المنتجات في <strong>المرحلة الخامسة</strong>.
            </p>
            @if (auth()->user()?->isAdmin())
                <div class="pt-2">
                    <a href="{{ route('staff.admin.management') }}" class="inline-flex items-center bg-brand-yellow text-brand-brown font-black px-4 py-2 rounded-xl text-xs sm:text-sm">
                        الدخول إلى مسار المدير الخاص
                    </a>
                </div>
            @endif
        </div>
    </main>
</body>
</html>