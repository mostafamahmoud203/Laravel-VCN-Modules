@extends('layouts.app')
@php $title = 'تسجيل الدخول'; @endphp

@section('content')
<div class="mx-auto max-w-xl rounded-[32px] border border-slate-200 bg-white p-8 shadow-xl shadow-slate-200/40">
    <div class="space-y-4 text-center">
        <p class="text-sm font-semibold uppercase tracking-[0.28em] text-indigo-600">دخول إلى حسابك</p>
        <h1 class="text-3xl font-semibold text-slate-900">مرحباً بعودتك</h1>
        <p class="text-slate-600">سجل دخولك للوصول إلى الكورسات والدروس الخاصة بك.</p>
    </div>

    <form class="mt-8 space-y-6" method="POST" action="{{ route('login.store') }}">
        @csrf
        <div class="space-y-4 rounded-3xl bg-slate-50 p-5">
            <div>
                <label for="email" class="block text-sm font-medium text-slate-700">البريد الإلكتروني</label>
                <input id="email" name="email" type="email" value="{{ old('email') }}" required autofocus class="mt-2 w-full rounded-2xl border border-slate-200 bg-white px-4 py-3 text-slate-900 shadow-sm outline-none focus:border-indigo-500 focus:ring-2 focus:ring-indigo-200" placeholder="example@mail.com">
                @error('email') <p class="mt-2 text-sm text-red-600">{{ $message }}</p> @enderror
            </div>
            <div>
                <label for="password" class="block text-sm font-medium text-slate-700">كلمة المرور</label>
                <input id="password" name="password" type="password" required class="mt-2 w-full rounded-2xl border border-slate-200 bg-white px-4 py-3 text-slate-900 shadow-sm outline-none focus:border-indigo-500 focus:ring-2 focus:ring-indigo-200" placeholder="••••••••">
                @error('password') <p class="mt-2 text-sm text-red-600">{{ $message }}</p> @enderror
            </div>
            <div class="flex items-center gap-3 text-sm text-slate-600">
                <label class="inline-flex items-center gap-2">
                    <input type="checkbox" name="remember" class="h-4 w-4 rounded border-slate-300 text-indigo-600 focus:ring-indigo-500">
                    تذكرني
                </label>
            </div>
        </div>

        <button type="submit" class="w-full rounded-2xl bg-indigo-600 px-6 py-3 text-sm font-semibold text-white transition hover:bg-indigo-700">دخول</button>
    </form>

    <p class="mt-6 text-center text-sm text-slate-500">ليس لديك حساب؟ <a href="{{ route('register.show') }}" class="font-semibold text-indigo-600 hover:text-indigo-700">سجل الآن</a></p>
</div>
@endsection
