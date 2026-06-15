@extends('layouts.app')
@php $title = config('app.name', 'VCN') . ' - الصفحة الرئيسية'; @endphp

@section('content')
<div class="space-y-10">
    <section class="overflow-hidden rounded-[32px] border border-slate-200 bg-white p-8 shadow-xl shadow-slate-200/40">
        <div class="grid gap-8 lg:grid-cols-[1.1fr_0.9fr] lg:items-center">
            <div class="space-y-6">
                <p class="inline-flex rounded-full bg-indigo-100 px-4 py-1 text-sm font-semibold text-indigo-700">منصة VCN التعليمية</p>
                <h1 class="text-4xl font-semibold text-slate-900 sm:text-5xl">ابدأ رحلة التعلم الآن</h1>
                <p class="max-w-xl text-slate-600">استكشف كورسات احترافية، تابع الدروس خطوة بخطوة، وادخل عالم المعرفة بطريقة عربية بسيطة وجذابة.</p>
                <div class="flex flex-col gap-3 sm:flex-row">
                    <a href="{{ route('courses.index') }}" class="inline-flex items-center justify-center rounded-2xl bg-slate-900 px-6 py-3 text-sm font-semibold text-white transition hover:bg-slate-800">تصفح الكورسات</a>
                    <a href="{{ route('register.show') }}" class="inline-flex items-center justify-center rounded-2xl border border-slate-200 bg-white px-6 py-3 text-sm font-semibold text-slate-900 transition hover:border-slate-300">سجل الآن</a>
                </div>
            </div>
            <div class="rounded-[28px] bg-gradient-to-br from-indigo-600 via-violet-500 to-fuchsia-500 p-8 text-white shadow-[0_20px_80px_-30px_rgba(99,102,241,0.65)]">
                <p class="text-sm uppercase tracking-[0.28em] text-indigo-100/80">انطلاق سريع</p>
                <h2 class="mt-4 text-3xl font-semibold">تعلم المهارات التي يحتاجها سوق العمل</h2>
                <p class="mt-4 text-slate-100/90">دورات عملية، دروس قابلة للتطبيق، ومتابعة واضحة للوصول لأهدافك التعليمية.</p>
                <div class="mt-8 grid gap-4 sm:grid-cols-2">
                    <div class="rounded-3xl bg-white/10 p-4">
                        <p class="text-xs uppercase tracking-[0.24em] text-indigo-100/75">كورسات</p>
                        <p class="mt-3 text-2xl font-semibold">20+</p>
                    </div>
                    <div class="rounded-3xl bg-white/10 p-4">
                        <p class="text-xs uppercase tracking-[0.24em] text-indigo-100/75">تقييم</p>
                        <p class="mt-3 text-2xl font-semibold">4.9/5</p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <section class="grid gap-6 lg:grid-cols-3">
        <div class="rounded-[32px] border border-slate-200 bg-white p-6 shadow-lg shadow-slate-200/40">
            <p class="text-sm font-semibold uppercase tracking-[0.24em] text-slate-500">المسار</p>
            <h3 class="mt-4 text-2xl font-semibold text-slate-900">تعلم بخطوات واضحة</h3>
            <p class="mt-3 text-slate-600">المحتوى مصمم ليستهدف الطلاب من البداية حتى مستوى الاحتراف.</p>
        </div>
        <div class="rounded-[32px] border border-slate-200 bg-white p-6 shadow-lg shadow-slate-200/40">
            <p class="text-sm font-semibold uppercase tracking-[0.24em] text-slate-500">تجربة</p>
            <h3 class="mt-4 text-2xl font-semibold text-slate-900">واجهة سهلة وسريعة</h3>
            <p class="mt-3 text-slate-600">نظام بسيط للعرض والتفاعل، مناسب لكل الأجهزة.</p>
        </div>
        <div class="rounded-[32px] border border-slate-200 bg-white p-6 shadow-lg shadow-slate-200/40">
            <p class="text-sm font-semibold uppercase tracking-[0.24em] text-slate-500">دعم</p>
            <h3 class="mt-4 text-2xl font-semibold text-slate-900">متابعة مستمرة</h3>
            <p class="mt-3 text-slate-600">تابع تقدمك بكل سهولة واحصل على توصيات لتحقيق أهدافك.</p>
        </div>
    </section>
</div>
@endsection
