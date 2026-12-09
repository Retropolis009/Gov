@extends('layouts.app')

@section('title', 'Federal B Area Block Map – Town Municipal Corporation Gulberg')

@section('content')
    <section class="bg-ink-900 py-10 text-white">
        <div class="page-shell">
            <p class="text-xs font-bold tracking-[0.18em] text-brand-400 uppercase">Maps</p>
            <h1 class="mt-2 text-3xl font-extrabold tracking-tight sm:text-4xl">Federal B Area Block-wise Map</h1>
            <p dir="rtl" class="urdu mt-2 text-base text-brand-200">فیڈرل بی ایریا بلاک وائز نقشہ</p>
        </div>
    </section>

    <section class="page-shell mt-8">
        <div class="rounded-2xl border border-ink-200 bg-white p-5">
            {{-- Map embed left blank as requested --}}
            <div class="blank-media aspect-[16/9] w-full rounded-xl" aria-hidden="true"></div>

            <div class="mt-5 grid grid-cols-3 gap-2 sm:grid-cols-4 lg:grid-cols-6">
                @for($i = 1; $i <= 22; $i++)
                    <a href="{{ route('gulberg360', ['block' => $i]) }}#g3-results"
                       class="rounded-lg border border-ink-200 px-3 py-2 text-center text-sm font-bold text-ink-700 transition hover:border-brand-500 hover:bg-brand-50 hover:text-brand-800">
                        Block {{ $i }}
                    </a>
                @endfor
            </div>

            <div class="mt-5 flex flex-wrap gap-3">
                <a href="https://goo.gl/maps/MXfHLRbPWCzoS4CD6" target="_blank" rel="noopener" class="btn-brand">Open Google Map</a>
                <a href="{{ route('gulberg360') }}" class="btn-outline">Search updates by block</a>
            </div>
        </div>
    </section>
@endsection
