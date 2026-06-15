@extends('layouts.app')
@php $title = 'لوحة التحكم'; @endphp

@section('content')
<div class="space-y-6">
    <div class="rounded-[32px] border border-slate-200 bg-white p-8 shadow-xl shadow-slate-200/40">
        <div class="flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between">
            <div>
                <h1 class="text-3xl font-semibold text-slate-900">أهلاً {{ auth()->user()->name }} 👋</h1>
                <p class="mt-2 text-slate-600">مرحباً بك في لوحة التحكم الخاصة بك. تابع تقدمك واستعرض المحتوى بسهولة.</p>
            </div>
            <form method="POST" action="{{ route('logout') }}" class="shrink-0">
                @csrf
                <button type="submit" class="rounded-2xl bg-slate-900 px-5 py-3 text-sm font-semibold text-white transition hover:bg-slate-800">تسجيل الخروج</button>
            </form>
        </div>
    </div>

    <div class="grid gap-6 lg:grid-cols-2">
        <div class="rounded-[32px] border border-slate-200 bg-white p-8 shadow-xl shadow-slate-200/40">
            <p class="text-sm font-semibold uppercase tracking-[0.24em] text-slate-500">الحساب</p>
            <div class="mt-6 space-y-3">
                <div class="rounded-3xl bg-slate-50 p-5">
                    <p class="text-sm text-slate-500">الإسم</p>
                    <p class="mt-2 text-xl font-semibold text-slate-900">{{ auth()->user()->name }}</p>
                </div>
                <div class="rounded-3xl bg-slate-50 p-5">
                    <p class="text-sm text-slate-500">البريد الإلكتروني</p>
                    <p class="mt-2 text-xl font-semibold text-slate-900">{{ auth()->user()->email }}</p>
                </div>
            </div>
        </div>

        <div class="rounded-[32px] border border-slate-200 bg-white p-8 shadow-xl shadow-slate-200/40">
            <p class="text-sm font-semibold uppercase tracking-[0.24em] text-slate-500">المشترك فيه</p>
            <p class="mt-4 text-slate-600">اعرض الكورسات التي تشترك بها وتابع دروسك من لوحة التحكم.</p>
            <a href="{{ route('courses.index') }}" class="mt-6 inline-flex rounded-2xl bg-indigo-600 px-6 py-3 text-sm font-semibold text-white transition hover:bg-indigo-700">تصفح الكورسات</a>
        </div>
    </div>
</div>
@endsection
