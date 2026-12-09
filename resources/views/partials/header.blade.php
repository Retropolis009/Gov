{{-- Site header: logo, search, maps dropdown, complaint centre --}}
<header class="sticky top-0 z-40 border-b border-ink-200 bg-white/95 backdrop-blur" x-data="{ mobileOpen: false, mapsOpen: false }">
    <div class="page-shell-wide flex h-16 items-center justify-between gap-4">
        <a href="{{ route('home') }}" class="flex items-center gap-3">
            {{-- logo placeholder (blank, as requested) --}}
            <span class="blank-media h-10 w-10 shrink-0 rounded-lg" aria-hidden="true"></span>
            <span class="leading-tight">
                <span class="block text-base font-extrabold tracking-tight text-ink-900">Gulberg Town</span>
                <span class="block text-[11px] font-semibold tracking-wide text-ink-500">Town Municipal Corporation</span>
            </span>
        </a>

        <nav class="hidden items-center gap-1 md:flex" aria-label="Primary">
            <a href="{{ route('gulberg360') }}" class="rounded-lg px-3.5 py-2 text-sm font-bold text-ink-700 transition hover:bg-ink-100 hover:text-ink-900">
                Search
            </a>

            <div class="relative" @click.outside="mapsOpen = false">
                <button type="button" @click="mapsOpen = !mapsOpen" :aria-expanded="mapsOpen"
                        class="flex items-center gap-1 rounded-lg px-3.5 py-2 text-sm font-bold text-ink-700 transition hover:bg-ink-100 hover:text-ink-900">
                    Maps
                    <svg class="h-3.5 w-3.5" viewBox="0 0 20 20" fill="currentColor" aria-hidden="true"><path fill-rule="evenodd" d="M5.22 8.22a.75.75 0 0 1 1.06 0L10 11.94l3.72-3.72a.75.75 0 1 1 1.06 1.06l-4.25 4.25a.75.75 0 0 1-1.06 0L5.22 9.28a.75.75 0 0 1 0-1.06Z" clip-rule="evenodd"/></svg>
                </button>
                <div x-show="mapsOpen" x-transition x-cloak
                     class="absolute right-0 mt-2 w-48 overflow-hidden rounded-xl border border-ink-200 bg-white py-1.5 shadow-lg">
                    <a href="https://goo.gl/maps/MXfHLRbPWCzoS4CD6" target="_blank" rel="noopener"
                       class="block px-4 py-2 text-sm font-semibold text-ink-700 hover:bg-ink-50 hover:text-brand-700">Google Map</a>
                    <a href="{{ route('block-map') }}"
                       class="block px-4 py-2 text-sm font-semibold text-ink-700 hover:bg-ink-50 hover:text-brand-700">Block-wise Map</a>
                </div>
            </div>

            <a href="{{ route('advance-search') }}" class="rounded-lg px-3.5 py-2 text-sm font-bold text-ink-700 transition hover:bg-ink-100 hover:text-ink-900">
                Advanced Search
            </a>

            <a href="{{ route('complaint.centre') }}" class="ml-2 inline-flex items-center rounded-lg bg-brand-600 px-4 py-2 text-sm font-bold text-white transition hover:bg-brand-700">
                Complaint Centre
            </a>
        </nav>

        <button type="button" class="rounded-lg border border-ink-200 p-2 text-ink-700 md:hidden"
                @click="mobileOpen = !mobileOpen" :aria-expanded="mobileOpen" aria-label="Menu">
            <svg x-show="!mobileOpen" class="h-5 w-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" d="M4 7h16M4 12h16M4 17h16"/></svg>
            <svg x-show="mobileOpen" x-cloak class="h-5 w-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" d="M6 6l12 12M18 6L6 18"/></svg>
        </button>
    </div>

    {{-- Mobile menu (Alpine) --}}
    <div x-show="mobileOpen" x-cloak x-transition.opacity class="border-t border-ink-200 bg-white md:hidden">
        <nav class="page-shell-wide flex flex-col gap-1 py-3" aria-label="Mobile">
            <a href="{{ route('gulberg360') }}" class="rounded-lg px-3 py-2.5 text-sm font-bold text-ink-700 hover:bg-ink-50">Search</a>
            <a href="https://goo.gl/maps/MXfHLRbPWCzoS4CD6" target="_blank" rel="noopener" class="rounded-lg px-3 py-2.5 text-sm font-bold text-ink-700 hover:bg-ink-50">Google Map</a>
            <a href="{{ route('block-map') }}" class="rounded-lg px-3 py-2.5 text-sm font-bold text-ink-700 hover:bg-ink-50">Block-wise Map</a>
            <a href="{{ route('advance-search') }}" class="rounded-lg px-3 py-2.5 text-sm font-bold text-ink-700 hover:bg-ink-50">Advanced Search</a>
            <a href="{{ route('complaint.centre') }}" class="mt-1 rounded-lg bg-brand-600 px-3 py-2.5 text-center text-sm font-bold text-white">Complaint Centre</a>
        </nav>
    </div>
</header>
