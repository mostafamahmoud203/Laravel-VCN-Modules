@extends('layouts.app')
@php $title = $lesson->title; @endphp

@section('content')
<div class="space-y-8">
    <div class="rounded-[32px] border border-slate-200 bg-white p-8 shadow-xl shadow-slate-200/40">
        <div class="flex flex-col gap-4 lg:flex-row lg:items-center lg:justify-between">
            <div>
                <h1 class="text-3xl font-semibold text-slate-900">{{ $lesson->title }}</h1>
                <p class="mt-3 text-slate-600">{{ Str::limit($lesson->content, 140) }}</p>
            </div>
            <a href="{{ route('lessons.index', $course) }}" class="rounded-2xl border border-slate-200 bg-slate-50 px-5 py-3 text-sm font-semibold text-slate-800 transition hover:border-slate-300 hover:bg-slate-100">رجوع إلى الدروس</a>
        </div>
    </div>

    <div class="rounded-[32px] border border-slate-200 bg-white p-8 shadow-xl shadow-slate-200/40">
        @if (session('status'))
            <div class="rounded-2xl bg-emerald-50 p-4 text-emerald-700">{{ session('status') }}</div>
        @endif

        <div class="prose prose-slate max-w-none text-slate-700">
            {!! nl2br(e($lesson->content)) !!}
        </div>

        <form method="POST" action="{{ route('lessons.complete', [$course, $lesson]) }}" class="mt-8">
            @csrf
            <button type="submit" class="rounded-2xl bg-indigo-600 px-6 py-3 text-sm font-semibold text-white transition hover:bg-indigo-700">أكمل الدرس</button>
        </form>
    </div>
</div>
@endsection
