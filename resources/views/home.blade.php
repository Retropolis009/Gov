@extends('layouts.app')

@section('title', 'Town Municipal Corporation Gulberg')

@section('content')
    {{-- ================= HERO ================= --}}
    <section class="relative overflow-hidden bg-gradient-to-br from-brand-800 via-brand-700 to-ink-900 text-white">
        <div class="page-shell relative py-14 sm:py-20">
            <p class="text-xs font-bold tracking-[0.2em] text-brand-300 uppercase">Federal B Area · Karachi</p>
            <h1 class="mt-3 max-w-3xl text-3xl font-extrabold leading-tight tracking-tight sm:text-5xl">
                Roads, water, parks, schools and health for the 22 blocks of Federal B Area.
            </h1>
            <p class="mt-3 max-w-2xl text-base text-brand-100 sm:text-lg">
                See what is being built in your UC and your block.
            </p>

            {{-- Search updates --}}
            <form action="{{ route('gulberg360') }}" method="GET" class="mt-7 flex max-w-xl gap-2">
                <label class="sr-only" for="hero-search">Search updates</label>
                <input id="hero-search" type="search" name="q" placeholder="Search updates"
                       class="w-full rounded-lg border-0 bg-white px-4 py-3 text-sm text-ink-900 placeholder:text-ink-400 focus:ring-2 focus:ring-brand-400">
                <button type="submit" class="shrink-0 rounded-lg bg-ink-900 px-5 py-3 text-sm font-bold text-white transition hover:bg-ink-800">Search</button>
            </form>

            {{-- Category chips --}}
            <div class="mt-6 flex flex-wrap gap-2">
                <a href="{{ route('category.show', 'roads') }}" class="chip">Roads</a>
                <a href="{{ route('category.show', 'water-and-sewerage') }}" class="chip">Water &amp; Sewerage</a>
                <a href="{{ route('category.show', 'parks') }}" class="chip">Parks</a>
                <a href="{{ route('category.show', 'schools') }}" class="chip">Schools</a>
                <a href="{{ route('category.show', 'health') }}" class="chip">Health</a>
            </div>

            {{-- CTAs --}}
            <div class="mt-8 flex flex-wrap gap-3">
                <a href="{{ route('complaint.create') }}" class="inline-flex items-center gap-2 rounded-lg bg-white px-5 py-3 text-sm font-bold text-brand-800 transition hover:bg-brand-50">
                    Register a Complaint
                    <span dir="rtl" class="urdu text-sm">شکایت درج کریں</span>
                </a>
                <a href="#gc-track" class="inline-flex items-center gap-2 rounded-lg border border-white/50 px-5 py-3 text-sm font-bold text-white transition hover:bg-white/10">
                    Check complaint status
                </a>
            </div>
        </div>
    </section>

    {{-- ================= GULBERG 360 BANNER ================= --}}
    <section class="page-shell -mt-8">
        <a href="{{ route('gulberg360') }}" class="group flex flex-col items-start gap-4 rounded-2xl border border-ink-200 bg-white p-6 shadow-lg sm:flex-row sm:items-center sm:justify-between">
            <div>
                <p class="text-2xl font-extrabold tracking-tight text-ink-900">GULBERG <span class="text-brand-600">360</span></p>
                <p dir="rtl" class="urdu mt-1 text-sm font-bold text-ink-600">آپ کی گلی سے اسکرین تک</p>
                <p class="mt-1 text-sm text-ink-500">A Digital Archive of Gulberg Town</p>
            </div>
            <span class="btn-brand">Explore Gulberg 360</span>
        </a>
    </section>

    {{-- ================= STATS ================= --}}
    <section class="page-shell mt-10">
        <div class="grid grid-cols-2 gap-4 sm:grid-cols-3 lg:grid-cols-5">
            <div class="rounded-xl border border-ink-200 bg-white p-5 text-center">
                <p class="text-3xl font-extrabold text-ink-900">{{ number_format($stats['updates']) }}</p>
                <p class="mt-1 text-sm font-bold text-ink-600">Updates published</p>
                <p dir="rtl" class="urdu text-xs font-bold text-brand-700">اپ ڈیٹس</p>
            </div>
            <div class="rounded-xl border border-ink-200 bg-white p-5 text-center">
                <p class="text-3xl font-extrabold text-ink-900">{{ number_format($stats['roads']) }}</p>
                <p class="mt-1 text-sm font-bold text-ink-600">Road works</p>
                <p dir="rtl" class="urdu text-xs font-bold text-brand-700">سڑکیں</p>
            </div>
            <div class="rounded-xl border border-ink-200 bg-white p-5 text-center">
                <p class="text-3xl font-extrabold text-ink-900">{{ number_format($stats['water']) }}</p>
                <p class="mt-1 text-sm font-bold text-ink-600">Water &amp; sewerage</p>
                <p dir="rtl" class="urdu text-xs font-bold text-brand-700">پانی و سیوریج</p>
            </div>
            <div class="rounded-xl border border-ink-200 bg-white p-5 text-center">
                <p class="text-3xl font-extrabold text-ink-900">{{ number_format($stats['parks']) }}</p>
                <p class="mt-1 text-sm font-bold text-ink-600">Park projects</p>
                <p dir="rtl" class="urdu text-xs font-bold text-brand-700">پارکس</p>
            </div>
            <div class="rounded-xl border border-ink-200 bg-white p-5 text-center">
                <p class="text-3xl font-extrabold text-ink-900">{{ number_format($stats['schools']) }}</p>
                <p class="mt-1 text-sm font-bold text-ink-600">Schools &amp; education</p>
                <p dir="rtl" class="urdu text-xs font-bold text-brand-700">تعلیم</p>
            </div>
        </div>
    </section>

    {{-- ================= OFFICIALS ================= --}}
    <section class="page-shell mt-14">
        <div class="grid gap-4 sm:grid-cols-3">
            @foreach([
                ['role' => 'Town Chairman', 'name' => 'Nusratullah', 'org' => 'Town Municipal Corporation Gulberg', 'org_ur' => 'ٹاؤن میونسپل کارپوریشن گلبرگ'],
                ['role' => 'Vice Chairman', 'name' => 'M. Ilyas', 'org' => null, 'org_ur' => null],
                ['role' => 'Municipal Commissioner', 'name' => 'Humair Ahmed', 'org' => null, 'org_ur' => null],
            ] as $official)
                <div class="card flex items-center gap-4 p-5">
                    <span class="blank-media h-20 w-20 shrink-0 rounded-full" aria-hidden="true"></span>
                    <div>
                        <p class="text-xs font-bold tracking-wide text-brand-700 uppercase">{{ $official['role'] }}</p>
                        <p class="mt-0.5 text-lg font-extrabold text-ink-900">{{ $official['name'] }}</p>
                        @if($official['org'])
                            <p class="text-xs font-semibold text-ink-500">{{ $official['org'] }}</p>
                            <p dir="rtl" class="urdu text-xs font-bold text-ink-600">{{ $official['org_ur'] }}</p>
                        @endif
                    </div>
                </div>
            @endforeach
        </div>
    </section>

    {{-- ================= LATEST UPDATES ================= --}}
    <section class="page-shell mt-16">
        <div class="flex flex-wrap items-end justify-between gap-3">
            <div>
                <p class="section-kicker">News</p>
                <h2 class="section-title mt-1 flex flex-wrap items-baseline gap-3">
                    Latest Updates
                    <span dir="rtl" class="urdu text-xl font-bold text-ink-600">تازہ ترین</span>
                </h2>
            </div>
            <a href="{{ route('gulberg360') }}" class="text-sm font-bold text-brand-700 hover:text-brand-800">All updates →</a>
        </div>
        <div class="mt-6 grid gap-5 sm:grid-cols-2 lg:grid-cols-3">
            @foreach($latest as $update)
                @include('partials.update-card', ['update' => $update])
            @endforeach
        </div>
    </section>

    {{-- ================= FLAGSHIP PROJECTS ================= --}}
    <section class="mt-16 bg-ink-900 py-14 text-white">
        <div class="page-shell">
            <p class="text-xs font-bold tracking-[0.18em] text-brand-400 uppercase">Projects</p>
            <h2 class="mt-1 text-2xl font-extrabold tracking-tight sm:text-3xl flex flex-wrap items-baseline gap-3">
                Flagship Projects
                <span dir="rtl" class="urdu text-xl text-ink-300">نمایاں منصوبے</span>
            </h2>

            <div class="mt-7 grid gap-4 sm:grid-cols-2 lg:grid-cols-3">
                @foreach([
                    ['en' => 'Taleem Card', 'ur' => 'تعلیم کارڈ', 'desc' => 'Rs10,000 digital education cards for thousands of students.', 'q' => 'Taleem Card'],
                    ['en' => 'Model Muhalla', 'ur' => 'ماڈل محلہ', 'desc' => "Karachi's first model neighbourhoods: lanes, lights, sewerage and parks.", 'q' => 'Model Muhalla'],
                    ['en' => 'Sponge Park', 'ur' => 'اسپنج پارک', 'desc' => "Pakistan's first sponge park, soaking up rain and ablution water.", 'q' => 'Sponge Park'],
                    ['en' => 'Samanabad Health Unit', 'ur' => 'سمن آباد ہیلتھ یونٹ', 'desc' => 'Specialist doctors, Rs50 consultation and low-cost tests.', 'q' => 'Samanabad Primary Health'],
                    ['en' => 'A.Q. Khan Tech Space', 'ur' => 'اے کیو خان ٹیک اسپیس', 'desc' => 'Modern computers and digital skills for government school children.', 'q' => 'Tech Space'],
                    ['en' => 'Model Schools', 'ur' => 'ماڈل اسکول', 'desc' => 'Restored government schools, led by Bahadur Yar Jang School.', 'q' => 'Bahadur Yar Jang'],
                ] as $project)
                    <a href="{{ route('gulberg360', ['q' => $project['q']]) }}#g3-results"
                       class="group rounded-xl border border-white/15 bg-white/5 p-5 transition hover:border-brand-400/60 hover:bg-white/10">
                        <p class="text-base font-extrabold">{{ $project['en'] }}</p>
                        <p dir="rtl" class="urdu mt-0.5 text-sm text-brand-300">{{ $project['ur'] }}</p>
                        <p class="mt-2 text-sm leading-relaxed text-ink-300">{{ $project['desc'] }}</p>
                        <span class="mt-3 inline-block text-sm font-bold text-brand-400">See updates →</span>
                    </a>
                @endforeach
            </div>
        </div>
    </section>

    {{-- ================= DEPARTMENTS ================= --}}
    <section class="page-shell mt-16">
        <p class="section-kicker">Departments</p>
        <h2 class="section-title mt-1 flex flex-wrap items-baseline gap-3">
            Our Work by Department
            <span dir="rtl" class="urdu text-xl font-bold text-ink-600">شعبہ جات</span>
        </h2>
        <div class="mt-6 grid grid-cols-2 gap-4 sm:grid-cols-3 lg:grid-cols-5">
            @foreach($departments as $department)
                <a href="{{ route('category.show', $department->slug) }}" class="card group flex flex-col p-4">
                    <span class="text-sm font-extrabold text-ink-900 group-hover:text-brand-700">{{ $department->name }}</span>
                    <span dir="rtl" class="urdu mt-1 text-sm font-bold text-ink-600">{{ $department->name_ur }}</span>
                    <span class="mt-3 text-xs font-bold text-brand-700">{{ $department->updates_count }} updates</span>
                </a>
            @endforeach
        </div>
    </section>

    {{-- ================= UNION COMMITTEES ================= --}}
    <section class="page-shell mt-16">
        <p class="section-kicker">Your area</p>
        <h2 class="section-title mt-1 flex flex-wrap items-baseline gap-3">
            Union Committees
            <span dir="rtl" class="urdu text-xl font-bold text-ink-600">یونین کمیٹیاں</span>
        </h2>
        <div class="mt-6 grid gap-4 sm:grid-cols-2 lg:grid-cols-4">
            @foreach($unionCommittees as $uc)
                <a href="{{ route('category.show', 'roads', ['uc' => $uc->uc_no]) }}" class="card group p-4">
                    <div class="flex items-center justify-between">
                        <span class="text-xs font-extrabold tracking-wide text-brand-700 uppercase">UC {{ $uc->uc_no }}</span>
                        <span class="text-[11px] font-bold text-ink-400">{{ $uc->updates_count }} updates</span>
                    </div>
                    <p class="mt-2 text-sm font-extrabold text-ink-900 group-hover:text-brand-700">
                        <strong>{{ $uc->name }}</strong>
                        <span dir="rtl" class="urdu font-bold text-ink-600">{{ $uc->name_ur }}</span>
                    </p>
                    <dl class="mt-3 space-y-1 text-xs text-ink-500">
                        <div class="flex justify-between gap-2"><dt class="font-semibold">Chairman</dt><dd class="font-bold text-ink-700">{{ $uc->chairman ?? '—' }}</dd></div>
                        <div class="flex justify-between gap-2"><dt class="font-semibold">Vice Chairman</dt><dd class="font-bold text-ink-700">{{ $uc->vice_chairman ?? '—' }}</dd></div>
                    </dl>
                </a>
            @endforeach
        </div>
    </section>

    {{-- ================= VIDEOS ================= --}}
    <section class="page-shell mt-16">
        <p class="section-kicker">Watch</p>
        <h2 class="section-title mt-1 flex flex-wrap items-baseline gap-3">
            Videos
            <span dir="rtl" class="urdu text-xl font-bold text-ink-600">ویڈیوز</span>
        </h2>
        <div class="mt-6 grid gap-5 sm:grid-cols-2">
            @foreach([1, 2] as $video)
                <div class="card overflow-hidden">
                    {{-- video placeholder (blank, as requested) --}}
                    <span class="blank-media block aspect-video w-full" aria-hidden="true"></span>
                    <div class="flex items-center justify-between p-4">
                        <span class="text-sm font-bold text-ink-700">Video {{ $video }}</span>
                        <span class="text-xs font-bold text-brand-700">YouTube</span>
                    </div>
                </div>
            @endforeach
        </div>
    </section>

    {{-- ================= GALLERY ================= --}}
    <section class="page-shell mt-16">
        <div class="flex flex-wrap items-end justify-between gap-3">
            <div>
                <p class="section-kicker">Photos</p>
                <h2 class="section-title mt-1 flex flex-wrap items-baseline gap-3">
                    Gallery
                    <span dir="rtl" class="urdu text-xl font-bold text-ink-600">گیلری</span>
                </h2>
            </div>
            <a href="{{ route('gallery') }}" class="text-sm font-bold text-brand-700 hover:text-brand-800">Open gallery →</a>
        </div>
        <div class="mt-6 grid grid-cols-2 gap-4 sm:grid-cols-3 lg:grid-cols-4">
            @foreach($galleryTiles as $tile)
                <a href="{{ route('category.show', $tile->slug) }}" class="group relative block overflow-hidden rounded-xl">
                    <span class="blank-media block aspect-square w-full" aria-hidden="true"></span>
                    <span class="absolute inset-x-0 bottom-0 bg-gradient-to-t from-ink-900/85 to-transparent p-3">
                        <span class="block text-sm font-extrabold text-white">{{ $tile->name }}</span>
                        <span dir="rtl" class="urdu block text-xs font-bold text-brand-200">{{ $tile->name_ur }}</span>
                    </span>
                </a>
            @endforeach
            <a href="{{ route('gallery') }}" class="flex aspect-square flex-col items-center justify-center rounded-xl border-2 border-dashed border-ink-300 p-4 text-center transition hover:border-brand-500">
                <span class="text-sm font-extrabold text-ink-700">See all photos</span>
                <span dir="rtl" class="urdu mt-1 text-xs font-bold text-ink-500">تمام تصاویر دیکھیں</span>
            </a>
        </div>
    </section>
@endsection
