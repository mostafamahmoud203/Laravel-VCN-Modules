@extends('layouts.app')
@php $title = 'تسجيل جديد'; @endphp

@section('content')
<div class="mx-auto max-w-xl rounded-[32px] border border-slate-200 bg-white p-8 shadow-xl shadow-slate-200/40">
    <div class="space-y-4 text-center">
        <p class="text-sm font-semibold uppercase tracking-[0.28em] text-indigo-600">فتح حساب جديد</p>
        <h1 class="text-3xl font-semibold text-slate-900">سجل في حسابك</h1>
        <p class="text-slate-600">ابدأ الآن واستفد من أفضل الكورسات.</p>
    </div>

    <form class="mt-8 space-y-6" method="POST" action="{{ route('register.store') }}">
        @csrf
        <div class="space-y-4 rounded-3xl bg-slate-50 p-5">
            <div>
                <label for="name" class="block text-sm font-medium text-slate-700">الاسم</label>
                <input id="name" name="name" value="{{ old('name') }}" type="text" required autofocus class="mt-2 w-full rounded-2xl border border-slate-200 bg-white px-4 py-3 text-slate-900 shadow-sm outline-none focus:border-indigo-500 focus:ring-2 focus:ring-indigo-200" placeholder="اكتب اسمك الكامل">
                @error('name') <p class="mt-2 text-sm text-red-600">{{ $message }}</p> @enderror
            </div>
            <div>
                <label for="email" class="block text-sm font-medium text-slate-700">البريد الإلكتروني</label>
                <input id="email" name="email" type="email" value="{{ old('email') }}" required class="mt-2 w-full rounded-2xl border border-slate-200 bg-white px-4 py-3 text-slate-900 shadow-sm outline-none focus:border-indigo-500 focus:ring-2 focus:ring-indigo-200" placeholder="example@mail.com">
                @error('email') <p class="mt-2 text-sm text-red-600">{{ $message }}</p> @enderror
            </div>
            <div>
                <label for="password" class="block text-sm font-medium text-slate-700">كلمة المرور</label>
                <input id="password" name="password" type="password" required class="mt-2 w-full rounded-2xl border border-slate-200 bg-white px-4 py-3 text-slate-900 shadow-sm outline-none focus:border-indigo-500 focus:ring-2 focus:ring-indigo-200" placeholder="••••••••">
                @error('password') <p class="mt-2 text-sm text-red-600">{{ $message }}</p> @enderror
            </div>
            <div>
                <label for="password_confirmation" class="block text-sm font-medium text-slate-700">تأكيد كلمة المرور</label>
                <input id="password_confirmation" name="password_confirmation" type="password" required class="mt-2 w-full rounded-2xl border border-slate-200 bg-white px-4 py-3 text-slate-900 shadow-sm outline-none focus:border-indigo-500 focus:ring-2 focus:ring-indigo-200" placeholder="أعد كتابة كلمة المرور">
            </div>
        </div>

        <button type="submit" class="w-full rounded-2xl bg-indigo-600 px-6 py-3 text-sm font-semibold text-white transition hover:bg-indigo-700">أنشئ حساباً</button>
    </form>

    <p class="mt-6 text-center text-sm text-slate-500">لديك حساب بالفعل؟ <a href="{{ route('login') }}" class="font-semibold text-indigo-600 hover:text-indigo-700">سجل الدخول</a></p>
</div>
@endsection
