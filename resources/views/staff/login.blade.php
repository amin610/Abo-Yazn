<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>دخول الموظفين — {{ config('restaurant.name') }}</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Cairo:wght@400;600;700;800;900&display=swap" rel="stylesheet">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="min-h-screen bg-brand-brown text-white flex items-center justify-center p-4 overflow-x-hidden">
    <div class="w-full max-w-md bg-white text-brand-brown rounded-3xl p-6 sm:p-8 shadow-2xl border-4 border-brand-yellow space-y-6">
        <div class="text-center space-y-2">
            <img src="{{ asset('images/abuyaznlogo.png') }}"
                 alt="{{ config('restaurant.name') }}"
                 class="w-16 h-16 mx-auto rounded-2xl object-contain bg-brand-yellow p-1 border border-brand-brown/15"
                 onerror="this.style.display='none'">
            <h1 class="text-2xl font-black text-brand-brown">دخول فريق العمل</h1>
            <p class="text-xs sm:text-sm font-bold text-brand-brown-dark/75">{{ config('restaurant.name') }} — {{ config('restaurant.slogan') }}</p>
        </div>

        @if ($errors->any())
            <div class="p-3.5 rounded-2xl bg-rose-50 border border-rose-200 text-rose-800 text-xs sm:text-sm font-bold space-y-1">
                @foreach ($errors->all() as $error)
                    <p>{{ $error }}</p>
                @endforeach
            </div>
        @endif

        <form method="POST" action="{{ route('staff.login.submit') }}" class="space-y-4">
            @csrf

            <div>
                <label for="email" class="block text-xs font-extrabold text-brand-brown mb-1.5">البريد الإلكتروني</label>
                <input id="email"
                       type="email"
                       name="email"
                       value="{{ old('email') }}"
                       required
                       autofocus
                       dir="ltr"
                       class="w-full rounded-xl border border-brand-brown/25 bg-brand-cream px-4 py-2.5 text-sm font-semibold text-right focus:outline-none focus:border-brand-brown">
            </div>

            <div>
                <label for="password" class="block text-xs font-extrabold text-brand-brown mb-1.5">كلمة المرور</label>
                <input id="password"
                       type="password"
                       name="password"
                       required
                       class="w-full rounded-xl border border-brand-brown/25 bg-brand-cream px-4 py-2.5 text-sm font-semibold focus:outline-none focus:border-brand-brown">
            </div>

            <div class="flex items-center justify-between text-xs font-bold text-brand-brown-dark/80">
                <label class="inline-flex items-center gap-2 cursor-pointer">
                    <input type="checkbox" name="remember" class="rounded accent-brand-brown">
                    <span>تذكرني</span>
                </label>
                <a href="{{ route('home') }}" class="text-brand-brown hover:underline font-extrabold">العودة للموقع</a>
            </div>

            <button type="submit"
                    class="w-full bg-brand-brown hover:bg-brand-brown-dark text-brand-yellow font-black py-3 rounded-2xl text-sm sm:text-base transition-colors cursor-pointer shadow-sm">
                تسجيل الدخول
            </button>
        </form>
    </div>
</body>
</html>