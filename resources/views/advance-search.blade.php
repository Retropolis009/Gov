@extends('layouts.app')

@section('title', 'Advance Search – Town Municipal Corporation Gulberg')

@section('content')
    <section class="bg-ink-900 py-10 text-white">
        <div class="page-shell">
            <p class="text-xs font-bold tracking-[0.18em] text-brand-400 uppercase">Find work in your area</p>
            <h1 class="mt-2 text-3xl font-extrabold tracking-tight sm:text-4xl">Advance Search</h1>
        </div>
    </section>

    <section class="page-shell mt-8">
        <form action="{{ route('advance-search') }}" method="GET" class="rounded-2xl border border-ink-200 bg-white p-5 shadow-sm">
            <div>
                <label class="field-label" for="a-q">
                    Name / keyword
                    <span dir="rtl" class="urdu font-normal text-ink-400">نام / لفظ</span>
                </label>
                <input id="a-q" type="search" name="q" value="{{ $filters['q'] }}" class="field-input">
            </div>

            <div class="mt-4 grid gap-4 sm:grid-cols-2 lg:grid-cols-4">
                <div>
                    <label class="field-label" for="a-uc">
                        UC · <span class="urdu" dir="rtl">یوسی</span>
                    </label>
                    <select id="a-uc" name="uc" class="field-input">
                        <option value="">All UCs</option>
                        @foreach($unionCommittees as $uc)
                            <option value="{{ $uc->uc_no }}" @selected($filters['uc'] == $uc->uc_no)>UC {{ $uc->uc_no }} {{ $uc->name }} ({{ $uc->updates()->published()->count() }})</option>
                        @endforeach
                    </select>
                </div>
                <div>
                    <label class="field-label" for="a-block">
                        Block · <span class="urdu" dir="rtl">بلاک</span>
                    </label>
                    <select id="a-block" name="block" class="field-input">
                        <option value="">All blocks</option>
                        @for($i = 1; $i <= 22; $i++)
                            <option value="{{ $i }}" @selected($filters['block'] == $i)>Block {{ $i }}</option>
                        @endfor
                    </select>
                </div>
                <div>
                    <label class="field-label" for="a-dept">
                        Department · <span class="urdu" dir="rtl">شعبہ</span>
                    </label>
                    <select id="a-dept" name="department" class="field-input">
                        <option value="">All departments</option>
                        @foreach($categories as $category)
                            <option value="{{ $category->slug }}" @selected($filters['department'] === $category->slug)>{{ $category->name }} ({{ $category->publishedUpdates()->count() }})</option>
                        @endforeach
                    </select>
                </div>
                <div class="grid grid-cols-2 gap-3">
                    <div>
                        <label class="field-label" for="a-from">
                            From · <span class="urdu" dir="rtl">سے</span>
                        </label>
                        <input id="a-from" type="date" name="from" value="{{ $filters['from'] }}" class="field-input">
                    </div>
                    <div>
                        <label class="field-label" for="a-to">
                            To · <span class="urdu" dir="rtl">تک</span>
                        </label>
                        <input id="a-to" type="date" name="to" value="{{ $filters['to'] }}" class="field-input">
                    </div>
                </div>
            </div>

            <div class="mt-5 flex flex-wrap items-center gap-3">
                <button type="submit" class="btn-brand">
                    Search · <span class="urdu" dir="rtl">تلاش کریں</span>
                </button>
                <a href="{{ route('advance-search') }}" class="text-sm font-bold text-ink-500 underline hover:text-ink-700">Reset</a>
            </div>
        </form>

        {{-- Results --}}
        @if($results !== null)
            <div class="mt-8">
                <p class="text-sm font-bold text-ink-500">{{ $results->total() }} result{{ $results->total() === 1 ? '' : 's' }}</p>

                @if($results->isEmpty())
                    <p class="mt-4 rounded-xl border border-dashed border-ink-300 p-8 text-center text-sm font-semibold text-ink-500">
                        Nothing found — try fewer filters.
                    </p>
                @else
                    <div class="mt-4 grid gap-5 sm:grid-cols-2 lg:grid-cols-3">
                        @foreach($results as $update)
                            @include('partials.update-card', ['update' => $update])
                        @endforeach
                    </div>
                    <div class="mt-8">{{ $results->links() }}</div>
                @endif
            </div>
        @endif
    </section>
@endsection
