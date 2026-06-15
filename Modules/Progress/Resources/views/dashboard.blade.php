@extends('layouts.app')
@php $title = 'لوحة التحكم'; @endphp

@section('content')
<div class="space-y-8">
    <div class="rounded-[32px] border border-slate-200 bg-white p-8 shadow-xl shadow-slate-200/40">
        <div class="flex flex-col gap-4 lg:flex-row lg:items-center lg:justify-between">
            <div>
                <h1 class="text-3xl font-semibold text-slate-900">مرحبا {{ auth()->user()->name }}</h1>
                <p class="mt-2 text-slate-600">تابع تقدمك في الكورسات واستكمل الدروس بخطوات واضحة.</p>
            </div>
            <a href="{{ route('courses.index') }}" class="rounded-2xl bg-indigo-600 px-6 py-3 text-sm font-semibold text-white transition hover:bg-indigo-700">تصفّح الكورسات</a>
        </div>
    </div>

    <div class="grid gap-6 xl:grid-cols-2">
        @forelse ($items as $item)
            <article class="rounded-[28px] border border-slate-200 bg-white p-6 shadow-lg shadow-slate-200/40">
                <div class="flex items-center justify-between gap-4">
                    <div>
                        <h2 class="text-xl font-semibold text-slate-900">{{ $item['course']->title }}</h2>
                        <p class="mt-2 text-slate-600">{{ $item['done'] }} من {{ $item['total'] }} درس مكتمل</p>
                    </div>
                    <a href="{{ route('lessons.index', $item['course']) }}" class="rounded-2xl border border-slate-200 bg-slate-50 px-4 py-3 text-sm font-semibold text-slate-800 transition hover:border-slate-300 hover:bg-slate-100">أكمل الآن</a>
                </div>
            </article>
        @empty
            <div class="rounded-[28px] border border-slate-200 bg-white p-8 shadow-lg shadow-slate-200/40">
                <p class="text-slate-600">لم تشترك في أي كورس حتى الآن. ابدأ باختيار كورس جديد.</p>
                <a href="{{ route('courses.index') }}" class="mt-4 inline-flex rounded-2xl bg-indigo-600 px-6 py-3 text-sm font-semibold text-white transition hover:bg-indigo-700">تصفح الكورسات</a>
            </div>
        @endforelse
    </div>
</div>
@endsection
