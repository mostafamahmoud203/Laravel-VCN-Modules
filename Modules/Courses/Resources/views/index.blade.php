@extends('layouts.app')
@php $title = 'الكورسات المتاحة'; @endphp

@section('content')
<div class="space-y-8">
    <div class="rounded-[32px] border border-slate-200 bg-white p-8 shadow-xl shadow-slate-200/40">
        <h1 class="text-3xl font-semibold text-slate-900">الكورسات المتاحة</h1>
        <p class="mt-3 text-slate-600">اختر الكورس المناسب وابدأ التعلم فوراً.</p>
    </div>

    <div class="grid gap-6 md:grid-cols-2 xl:grid-cols-3">
        @forelse ($courses as $course)
            <article class="rounded-[28px] border border-slate-200 bg-white p-6 shadow-lg shadow-slate-200/40 transition hover:-translate-y-1 hover:shadow-xl">
                <h2 class="text-xl font-semibold text-slate-900">{{ $course->title }}</h2>
                <p class="mt-3 text-slate-600">{{ $course->description }}</p>
                <div class="mt-6 flex items-center justify-between gap-4">
                    <a href="{{ route('courses.show', $course) }}" class="rounded-2xl bg-indigo-600 px-5 py-3 text-sm font-semibold text-white transition hover:bg-indigo-700">عرض الكورس</a>
                </div>
            </article>
        @empty
            <div class="rounded-[28px] border border-slate-200 bg-white p-8 shadow-lg shadow-slate-200/40">
                <p class="text-slate-600">لا يوجد كورسات متاحة حالياً. تحقق مرة أخرى قريباً.</p>
            </div>
        @endforelse
    </div>
</div>
@endsection
