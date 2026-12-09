@extends('layouts.app')

@section('title', $category->name . ' – Town Municipal Corporation Gulberg')

@section('content')
    {{-- Department banner --}}
    <section class="bg-ink-900 py-10 text-white">
        <div class="page-shell">
            <p class="text-xs font-bold tracking-[0.18em] text-brand-400 uppercase">
                <a href="{{ route('home') }}" class="hover:text-brand-300">Home</a> · Departments
            </p>
            <h1 class="mt-2 flex flex-wrap items-baseline gap-3 text-3xl font-extrabold tracking-tight sm:text-4xl">
                {{ $category->name }}
                <span dir="rtl" class="urdu text-xl text-brand-300">{{ $category->name_ur }}</span>
            </h1>
            <p class="mt-2 text-sm font-semibold text-ink-300">{{ $updates->total() }} updates</p>
        </div>
    </section>

    {{-- Quick filters --}}
    <section class="page-shell mt-6">
        <form action="{{ route('category.show', $category->slug) }}" method="GET" class="flex flex-wrap items-end gap-3 rounded-xl border border-ink-200 bg-white p-4">
            <div>
                <label class="field-label" for="f-uc">UC · <span class="urdu" dir="rtl">یوسی</span></label>
                <select id="f-uc" name="uc" class="field-input">
                    <option value="">All UCs</option>
                    @foreach($unionCommittees as $uc)
                        <option value="{{ $uc->uc_no }}" @selected(request('uc') == $uc->uc_no)>UC {{ $uc->uc_no }} {{ $uc->name }}</option>
                    @endforeach
                </select>
            </div>
            <div>
                <label class="field-label" for="f-block">Block · <span class="urdu" dir="rtl">بلاک</span></label>
                <select id="f-block" name="block" class="field-input">
                    <option value="">All blocks</option>
                    @for($i = 1; $i <= 22; $i++)
                        <option value="{{ $i }}" @selected(request('block') == $i)>Block {{ $i }}</option>
                    @endfor
                </select>
            </div>
            <button type="submit" class="btn-brand">Filter</button>
            <a href="{{ route('category.show', $category->slug) }}" class="btn-outline">Reset</a>
        </form>
    </section>

    {{-- Listing --}}
    <section class="page-shell mt-8">
        @if($updates->isEmpty())
            <p class="rounded-xl border border-dashed border-ink-300 p-8 text-center text-sm font-semibold text-ink-500">
                No updates in this department yet.
            </p>
        @else
            <div class="grid gap-5 sm:grid-cols-2 lg:grid-cols-3">
                @foreach($updates as $update)
                    @include('partials.update-card', ['update' => $update])
                @endforeach
            </div>
            <div class="mt-8">{{ $updates->links() }}</div>
        @endif
    </section>
@endsection
