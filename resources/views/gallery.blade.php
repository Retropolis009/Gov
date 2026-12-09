@extends('layouts.app')

@section('title', 'Gallery – Town Municipal Corporation Gulberg')

@section('content')
    <section class="bg-ink-900 py-10 text-white">
        <div class="page-shell">
            <p class="text-xs font-bold tracking-[0.18em] text-brand-400 uppercase">Photos</p>
            <h1 class="mt-2 flex flex-wrap items-baseline gap-3 text-3xl font-extrabold tracking-tight sm:text-4xl">
                Gallery
                <span dir="rtl" class="urdu text-xl text-brand-300">گیلری</span>
            </h1>
        </div>
    </section>

    <section class="page-shell mt-8"
             x-data="{ open: false, current: null }"
             @keydown.escape.window="open = false">
        <div class="grid grid-cols-2 gap-4 sm:grid-cols-3 lg:grid-cols-4">
            @foreach($updates as $update)
                <button type="button" class="card group overflow-hidden p-0 text-left"
                        @click="open = true; current = {{ $update->id }}">
                    <span class="blank-media block aspect-square w-full" aria-hidden="true"></span>
                    <span class="block p-3">
                        <span class="flex items-center justify-between text-[11px] font-bold tracking-wide text-ink-500 uppercase">
                            @if($update->category)<span class="pill">{{ $update->category->name }}</span>@endif
                            <time>{{ $update->display_date }}</time>
                        </span>
                        <span dir="rtl" class="urdu mt-1.5 line-clamp-2 block text-sm font-bold text-ink-900 group-hover:text-brand-700">{{ $update->title_ur }}</span>
                    </span>
                </button>
            @endforeach
        </div>

        <div class="mt-8">{{ $updates->links() }}</div>

        {{-- Lightbox (media stays blank) --}}
        <div x-show="open" x-cloak x-transition.opacity class="fixed inset-0 z-50 flex items-center justify-center bg-ink-900/90 p-4" role="dialog" aria-modal="true">
            <button type="button" class="absolute top-4 right-4 rounded-full bg-white/10 p-2 text-white hover:bg-white/20" @click="open = false" aria-label="Close">✕</button>
            <button type="button" class="absolute left-4 rounded-full bg-white/10 p-3 text-white hover:bg-white/20" @click="$dispatch('noop')" aria-label="Previous">‹</button>
            <button type="button" class="absolute right-4 rounded-full bg-white/10 p-3 text-white hover:bg-white/20" @click="$dispatch('noop')" aria-label="Next">›</button>
            <div class="w-full max-w-3xl">
                <span class="blank-media block aspect-[4/3] w-full rounded-xl" aria-hidden="true"></span>
                <div class="mt-3 flex items-center justify-between gap-4">
                    <a href="{{ route('gulberg360') }}" class="text-sm font-bold text-white underline">Read update</a>
                    <span class="text-xs font-bold text-ink-300">✕</span>
                </div>
            </div>
        </div>
    </section>
@endsection
