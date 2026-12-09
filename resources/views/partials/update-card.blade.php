{{--
    Reusable update card — blank media, category pill, date, Urdu title, English excerpt.
    Usage: @include('partials.update-card', ['update' => $update])
--}}
<article class="card group flex flex-col overflow-hidden">
    <a href="{{ route('updates.show', $update->slug) }}" class="block">
        <span class="blank-media block aspect-[4/3] w-full" aria-hidden="true"></span>
    </a>
    <div class="flex flex-1 flex-col p-4">
        <div class="flex items-center gap-2 text-[11px] font-bold tracking-wide text-ink-500 uppercase">
            @if($update->category)
                <span class="pill">{{ $update->category->name }}</span>
            @endif
            <time datetime="{{ optional($update->published_at)->toDateString() }}">{{ $update->display_date }}</time>
        </div>
        <a href="{{ route('updates.show', $update->slug) }}" class="mt-2.5 block">
            <span dir="rtl" class="urdu block text-base font-bold leading-loose text-ink-900 group-hover:text-brand-700">{{ $update->title_ur }}</span>
            <span class="mt-1.5 block text-sm font-semibold leading-snug text-ink-600 group-hover:text-ink-800">{{ $update->title_en }}</span>
        </a>
        @if($update->excerpt_en)
            <p class="mt-2 line-clamp-2 text-sm leading-relaxed text-ink-500">{{ $update->excerpt_en }}</p>
        @endif
    </div>
</article>
