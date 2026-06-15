@extends('layouts.app')
@php $title = $course->title; @endphp

@section('content')
<div class="space-y-8">
    <div class="rounded-[32px] border border-slate-200 bg-white p-8 shadow-xl shadow-slate-200/40">
        <div class="flex flex-col gap-4 lg:flex-row lg:items-center lg:justify-between">
            <div>
                <h1 class="text-3xl font-semibold text-slate-900">{{ $course->title }}</h1>
                <p class="mt-3 text-slate-600">{{ $course->description }}</p>
            </div>
            <div class="flex flex-col gap-3 sm:flex-row">
                @auth
                    <form method="POST" action="{{ route('enroll.store', $course) }}">
                        @csrf
                        <button type="submit" class="rounded-2xl bg-indigo-600 px-6 py-3 text-sm font-semibold text-white transition hover:bg-indigo-700">اشترك في الكورس</button>
                    </form>
                @else
                    <a href="{{ route('login') }}" class="rounded-2xl bg-slate-900 px-6 py-3 text-sm font-semibold text-white transition hover:bg-slate-800">سجل دخول للمتابعة</a>
                @endauth
            </div>
        </div>
    </div>

    <div class="rounded-[32px] border border-slate-200 bg-white p-8 shadow-xl shadow-slate-200/40">
        <h2 class="text-2xl font-semibold text-slate-900">تفاصيل الكورس</h2>
        <p class="mt-4 text-slate-600">{{ $course->description }}</p>
        <div class="mt-6 flex items-center gap-4 text-sm text-slate-500">
            <span class="inline-flex items-center rounded-full bg-slate-100 px-3 py-2">{{ $course->lessons_count ?? 'عدد الدروس غير متوفر' }} دروس</span>
            <a href="{{ route('lessons.index', $course) }}" class="rounded-full border border-slate-200 bg-slate-50 px-4 py-2 text-slate-700 transition hover:border-slate-300 hover:bg-slate-100">عرض الدروس</a>
        </div>
    </div>
</div>
@endsection
