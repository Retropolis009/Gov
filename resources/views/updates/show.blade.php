@extends('layouts.app')

@section('title', $update->title_ur . ' – Town Municipal Corporation Gulberg')

@section('content')
    <article class="page-shell mt-8">
        {{-- Hero media (blank) --}}
        <div class="blank-media aspect-video w-full rounded-2xl" aria-hidden="true"></div>

        {{-- Meta --}}
        <div class="mt-6 flex flex-wrap items-center gap-3 text-xs font-bold tracking-wide text-ink-500 uppercase">
            @if($update->category)
                <a href="{{ route('category.show', $update->category->slug) }}" class="pill">{{ $update->category->name }}</a>
            @endif
            <time datetime="{{ optional($update->published_at)->toDateString() }}">{{ $update->display_date }}</time>
            @if($update->block_no)<span class="text-ink-400">Block {{ $update->block_no }}</span>@endif
            @foreach($update->unionCommittees as $uc)
                <span class="text-ink-400">UC {{ $uc->uc_no }} {{ $uc->name }}</span>
            @endforeach
        </div>

        {{-- Urdu body first --}}
        @if($update->body_ur)
            <div dir="rtl" class="urdu mt-6 space-y-4 text-base text-ink-800">
                @foreach(preg_split('/\n\s*\n/', $update->body_ur) as $paragraph)
                    @if(trim($paragraph) !== '')
                        <p>{{ $paragraph }}</p>
                    @endif
                @endforeach
            </div>
        @endif

        <hr class="my-8 border-ink-200">

        {{-- English body --}}
        <h1 class="text-2xl font-extrabold tracking-tight text-ink-900 sm:text-3xl">{{ $update->title_en }}</h1>
        <div class="mt-4 space-y-4 text-base leading-relaxed text-ink-700">
            @if($update->body_en)
                @foreach(preg_split('/\n\s*\n/', $update->body_en) as $paragraph)
                    @if(trim($paragraph) !== '')
                        <p>{{ $paragraph }}</p>
                    @endif
                @endforeach
            @elseif($update->excerpt_en)
                <p>{{ $update->excerpt_en }}</p>
            @endif
        </div>

        {{-- Photos (blank) --}}
        @if($update->photo_count > 0)
            <section class="mt-10">
                <div class="flex items-baseline justify-between gap-3">
                    <h2 class="flex items-baseline gap-3">
                        <span class="text-lg font-extrabold text-ink-900">Photos</span>
                        <span class="text-lg font-extrabold text-brand-600">{{ $update->photo_count }}</span>
                    </h2>
                    <span dir="rtl" class="urdu text-sm font-bold text-ink-600">تصاویر</span>
                </div>
                <div class="mt-4 grid grid-cols-2 gap-3 sm:grid-cols-3 lg:grid-cols-5">
                    @for($i = 0; $i < min($update->photo_count, 10); $i++)
                        <span class="blank-media aspect-square w-full rounded-lg" aria-hidden="true"></span>
                    @endfor
                </div>
            </section>
        @endif

        {{-- Related --}}
        @if($related->isNotEmpty())
            <section class="mt-14 border-t border-ink-200 pt-10">
                <h2 class="section-title text-xl">More from {{ $update->category?->name ?? 'this department' }}</h2>
                <div class="mt-5 grid gap-5 sm:grid-cols-2 lg:grid-cols-4">
                    @foreach($related as $item)
                        @include('partials.update-card', ['update' => $item])
                    @endforeach
                </div>
            </section>
        @endif
    </article>
@endsection
