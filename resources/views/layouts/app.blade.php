<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" dir="rtl">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $title ?? config('app.name', 'VCN') }}</title>

    @fonts

    @if (file_exists(public_path('build/manifest.json')) || file_exists(public_path('hot')))
        @vite(['resources/css/app.css', 'resources/js/app.js'])
    @else
        @vite(['resources/css/app.css'])
    @endif
</head>
<body class="min-h-screen bg-slate-50 text-slate-900 antialiased">
    <div class="min-h-screen flex flex-col">
        <header class="sticky top-0 z-30 border-b border-slate-200 bg-white/90 backdrop-blur">
            <div class="mx-auto flex max-w-7xl items-center justify-between gap-4 px-4 py-4 sm:px-6 lg:px-8">
                <a href="{{ route('home') ?? url('/') }}" class="text-lg font-semibold text-slate-900">{{ config('app.name', 'VCN') }}</a>

                <nav class="flex items-center gap-3 text-sm">
                    <a href="{{ route('courses.index') }}" class="rounded-full border border-slate-200 bg-slate-50 px-4 py-2 text-slate-700 transition hover:border-slate-300 hover:bg-slate-100">الكورسات</a>
                    @auth
                        <a href="{{ route('dashboard') }}" class="rounded-full bg-slate-900 px-4 py-2 text-white transition hover:bg-slate-800">لوحة التحكم</a>
                    @else
                        <a href="{{ route('login') }}" class="rounded-full border border-slate-200 bg-slate-50 px-4 py-2 text-slate-700 transition hover:border-slate-300 hover:bg-slate-100">دخول</a>
                        <a href="{{ route('register.show') }}" class="rounded-full bg-indigo-600 px-4 py-2 text-white transition hover:bg-indigo-700">سجل الآن</a>
                    @endauth
                </nav>
            </div>
        </header>

        <main class="flex-1 py-10 px-4 sm:px-6 lg:px-8">
            <div class="mx-auto max-w-7xl">
                @yield('content')
            </div>
        </main>

        <footer class="border-t border-slate-200 bg-white/90 py-6 text-center text-sm text-slate-500">
            <p>© {{ date('Y') }} {{ config('app.name', 'VCN') }}. جميع الحقوق محفوظة.</p>
        </footer>
    </div>
</body>
</html>
