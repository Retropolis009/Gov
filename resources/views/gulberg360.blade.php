@extends('layouts.app')

@section('title', 'Gulberg360 – Town Municipal Corporation Gulberg')
@section('meta_description', 'A digital archive of Gulberg Town — search every update by UC, block, department, year and month.')

@section('content')
    {{-- Special minimal header for the archive --}}
    <div class="border-b border-ink-200 bg-ink-900 text-white">
        <div class="page-shell flex items-center justify-between py-3">
            <a href="{{ route('home') }}" class="flex items-center gap-2.5 text-sm font-bold">
                <span class="blank-media h-8 w-8 rounded-md" aria-hidden="true"></span>
                <span>← tmcgulberg.com</span>
            </a>
            <a href="{{ route('complaint.centre') }}" class="rounded-lg bg-brand-600 px-3.5 py-1.5 text-xs font-bold text-white hover:bg-brand-500">Complaint Centre</a>
        </div>
    </div>

    {{-- Title block --}}
    <section id="g3-results" class="bg-gradient-to-br from-brand-800 to-ink-900 py-12 text-white">
        <div class="page-shell text-center">
            <h1 class="text-4xl font-extrabold tracking-tight sm:text-5xl">GULBERG <span class="text-brand-400">360</span></h1>
            <p dir="rtl" class="urdu mt-2 text-base text-brand-200">آپ کی گلی سے اسکرین تک</p>
            <p class="mt-1 text-sm font-semibold text-ink-300">From Your Street to Your Screen</p>
            <p class="mt-4 text-xs font-bold tracking-[0.18em] text-brand-300 uppercase">A digital archive of Gulberg Town</p>
        </div>
    </section>

    {{-- Search + filters (Alpine submits the GET form) --}}
    <section class="page-shell -mt-6" x-data>
        <form action="{{ route('gulberg360') }}" method="GET" id="g3-form"
              class="rounded-2xl border border-ink-200 bg-white p-5 shadow-lg">
            <div class="flex gap-2">
                <label class="sr-only" for="g3-q">Search</label>
                <input id="g3-q" type="search" name="q" value="{{ $filters['q'] ?? '' }}" placeholder="Search"
                       class="field-input">
                <button type="submit" class="btn-brand shrink-0">Search</button>
            </div>

            <p class="mt-4 text-[11px] font-bold tracking-wide text-ink-400 uppercase">Filters · UC, block, department, date</p>

            <div class="mt-2 grid gap-3 sm:grid-cols-2 lg:grid-cols-5">
                <div>
                    <label class="field-label" for="g3-uc">UC · <span class="urdu" dir="rtl">یوسی</span></label>
                    <select id="g3-uc" name="uc" class="field-input">
                        <option value="">All UCs</option>
                        @foreach($unionCommittees as $uc)
                            <option value="{{ $uc->uc_no }}" @selected(($filters['uc'] ?? null) == $uc->uc_no)>UC {{ $uc->uc_no }} {{ $uc->name }}</option>
                        @endforeach
                    </select>
                </div>
                <div>
                    <label class="field-label" for="g3-block">Block · <span class="urdu" dir="rtl">بلاک</span></label>
                    <select id="g3-block" name="block" class="field-input">
                        <option value="">All blocks</option>
                        @for($i = 1; $i <= 22; $i++)
                            <option value="{{ $i }}" @selected(($filters['block'] ?? null) == $i)>Block {{ $i }}</option>
                        @endfor
                    </select>
                </div>
                <div>
                    <label class="field-label" for="g3-dept">Department · <span class="urdu" dir="rtl">شعبہ</span></label>
                    <select id="g3-dept" name="department" class="field-input">
                        <option value="">All departments</option>
                        @foreach($categories as $category)
                            <option value="{{ $category->slug }}" @selected(($filters['department'] ?? null) === $category->slug)>{{ $category->name }}</option>
                        @endforeach
                    </select>
                </div>
                <div>
                    <label class="field-label" for="g3-year">Year · <span class="urdu" dir="rtl">سال</span></label>
                    <select id="g3-year" name="year" class="field-input">
                        <option value="">All years</option>
                        @foreach([2026, 2025, 2024, 2023] as $year)
                            <option value="{{ $year }}" @selected(($filters['year'] ?? null) == $year)>{{ $year }}</option>
                        @endforeach
                    </select>
                </div>
                <div>
                    <label class="field-label" for="g3-month">Month · <span class="urdu" dir="rtl">مہینہ</span></label>
                    <select id="g3-month" name="month" class="field-input">
                        <option value="">All months</option>
                        @foreach(range(1, 12) as $month)
                            <option value="{{ $month }}" @selected(($filters['month'] ?? null) == $month)>{{ DateTime::createFromFormat('!m', $month)->format('F') }}</option>
                        @endforeach
                    </select>
                </div>
            </div>

            <div class="mt-4 flex flex-wrap gap-3">
                <button type="submit" class="btn-brand">Show results · <span class="urdu" dir="rtl">نتائج دکھائیں</span></button>
                <a href="{{ route('gulberg360') }}" class="btn-outline">Reset</a>
            </div>
        </form>
    </section>

    {{-- Results --}}
    <section class="page-shell mt-10">
        <h2 class="flex flex-wrap items-baseline gap-3">
            <span class="section-title">Latest work</span>
            <span dir="rtl" class="urdu text-lg font-bold text-ink-600">تازہ ترین کام</span>
        </h2>

        @if($updates->isEmpty())
            <p class="mt-6 rounded-xl border border-dashed border-ink-300 p-8 text-center text-sm font-semibold text-ink-500">
                No updates match these filters.
            </p>
        @else
            <div class="mt-6 grid gap-5 sm:grid-cols-2 lg:grid-cols-3">
                @foreach($updates as $update)
                    <article class="card group flex flex-col overflow-hidden">
                        <a href="{{ route('updates.show', $update->slug) }}"><span class="blank-media block aspect-[4/3] w-full" aria-hidden="true"></span></a>
                        <div class="flex flex-1 flex-col p-4">
                            <div class="flex flex-wrap items-center gap-2 text-[11px] font-bold tracking-wide text-ink-500 uppercase">
                                <time>{{ $update->display_date }}</time>
                                @if($update->category)<span class="pill">{{ $update->category->name }}</span>@endif
                                @if($update->block_no)<span class="text-ink-400">Block {{ $update->block_no }}</span>@endif
                                @foreach($update->unionCommittees as $uc)<span class="text-ink-400">UC {{ $uc->uc_no }} {{ $uc->name }}</span>@endforeach
                            </div>
                            <a href="{{ route('updates.show', $update->slug) }}" class="mt-2.5 block">
                                <span dir="rtl" class="urdu block text-base font-bold leading-loose text-ink-900 group-hover:text-brand-700">{{ $update->title_ur }}</span>
                                <span class="mt-1 block text-sm font-semibold text-ink-600">{{ $update->title_en }}</span>
                            </a>
                        </div>
                    </article>
                @endforeach
            </div>

            <div class="mt-8">
                {{ $updates->links() }}
            </div>
        @endif

        <p dir="rtl" class="urdu mt-8 text-center text-sm font-bold text-ink-500">ریکارڈ مسلسل شامل کیے جا رہے ہیں</p>
    </section>
@endsection
