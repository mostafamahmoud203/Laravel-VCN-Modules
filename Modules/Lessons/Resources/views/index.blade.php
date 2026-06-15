@extends('layouts.app')
@php $title = 'دروس ' . $course->title; @endphp

@section('content')
<div class="space-y-8">
    <div class="rounded-[32px] border border-slate-200 bg-white p-8 shadow-xl shadow-slate-200/40">
        <h1 class="text-3xl font-semibold text-slate-900">دروس: {{ $course->title }}</h1>
        <p class="mt-3 text-slate-600">اختر الدرس الذي ترغب في متابعته داخل الكورس.</p>
    </div>

    <div class="grid gap-6">
        @forelse ($lessons as $lesson)
            <article class="rounded-[28px] border border-slate-200 bg-white p-6 shadow-lg shadow-slate-200/40 transition hover:-translate-y-1 hover:shadow-xl">
                <h2 class="text-xl font-semibold text-slate-900">{{ $lesson->title }}</h2>
                <p class="mt-3 text-slate-600">{{ Str::limit($lesson->content, 120) }}</p>
                <div class="mt-6 flex items-center justify-between gap-4">
                    <a href="{{ route('lessons.show', [$course, $lesson]) }}" class="rounded-2xl bg-indigo-600 px-5 py-3 text-sm font-semibold text-white transition hover:bg-indigo-700">افتح الدرس</a>
                </div>
            </article>
        @empty
            <div class="rounded-[28px] border border-slate-200 bg-white p-8 shadow-lg shadow-slate-200/40">
                <p class="text-slate-600">لا توجد دروس متاحة لهذا الكورس بعد.</p>
            </div>
        @endforelse
    </div>

    <div class="rounded-[28px] border border-slate-200 bg-white p-6 shadow-lg shadow-slate-200/40">
        <a href="{{ route('courses.show', $course) }}" class="inline-flex rounded-2xl border border-slate-200 bg-slate-50 px-5 py-3 text-sm font-semibold text-slate-800 transition hover:border-slate-300 hover:bg-slate-100">رجوع للكورس</a>
    </div>
</div>
@endsection
