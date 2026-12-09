{{-- Town Info + Contact + promo cards + site footer — appears on every page --}}
<footer class="mt-16 border-t border-ink-200 bg-ink-50">
    <div class="page-shell grid gap-10 py-12 lg:grid-cols-2">
        {{-- Town Info معلومات --}}
        <section>
            <h2 class="flex items-baseline justify-between gap-3">
                <span class="text-lg font-extrabold text-ink-900">Town Info</span>
                <span class="urdu text-base font-bold text-ink-600">معلومات</span>
            </h2>
            <dl class="mt-4 divide-y divide-ink-200 rounded-xl border border-ink-200 bg-white">
                <div class="flex items-center justify-between px-4 py-3">
                    <dt class="text-sm font-semibold text-ink-500">City</dt>
                    <dd class="text-sm font-bold text-ink-900">Karachi, Sindh</dd>
                </div>
                <div class="flex items-center justify-between px-4 py-3">
                    <dt class="text-sm font-semibold text-ink-500">Area</dt>
                    <dd class="text-sm font-bold text-ink-900">Federal B Area</dd>
                </div>
                <div class="flex items-center justify-between px-4 py-3">
                    <dt class="text-sm font-semibold text-ink-500">Blocks · UCs</dt>
                    <dd class="text-sm font-bold text-ink-900">22 · 8</dd>
                </div>
                <div class="flex items-center justify-between px-4 py-3">
                    <dt class="text-sm font-semibold text-ink-500">Population</dt>
                    <dd class="text-sm font-bold text-ink-900">753,490</dd>
                </div>
                <div class="flex items-center justify-between px-4 py-3">
                    <dt class="text-sm font-semibold text-ink-500">Postal codes</dt>
                    <dd class="text-sm font-bold text-ink-900">75950, 76400, 79054</dd>
                </div>
            </dl>
            <a href="https://goo.gl/maps/MXfHLRbPWCzoS4CD6" target="_blank" rel="noopener" class="btn-outline mt-4">
                <svg class="h-4 w-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M15 10.5a3 3 0 1 1-6 0 3 3 0 0 1 6 0Z"/><path stroke-linecap="round" stroke-linejoin="round" d="M19.5 10.5c0 7.142-7.5 11.25-7.5 11.25S4.5 17.642 4.5 10.5a7.5 7.5 0 1 1 15 0Z"/></svg>
                Open map
            </a>
        </section>

        {{-- Contact رابطہ --}}
        <section>
            <h2 class="flex items-baseline justify-between gap-3">
                <span class="text-lg font-extrabold text-ink-900">Contact</span>
                <span class="urdu text-base font-bold text-ink-600">رابطہ</span>
            </h2>
            <address class="mt-4 rounded-xl border border-ink-200 bg-white p-4 text-sm leading-relaxed not-italic text-ink-700">
                1185 Rashid Minhas Road, Federal B Area Block 16, Gulberg Town, Karachi 75950
            </address>
            <div class="mt-4 flex flex-wrap gap-3">
                <a href="{{ route('complaint.create') }}" class="btn-brand">Register a Complaint</a>
                <a href="mailto:tmcgulberg@gmail.com" class="btn-outline">tmcgulberg@gmail.com</a>
            </div>
        </section>
    </div>

    {{-- Promo cards --}}
    <div class="page-shell grid gap-4 pb-12 sm:grid-cols-2">
        <a href="{{ route('advance-search') }}" class="group rounded-xl border border-ink-200 bg-white p-5 transition hover:border-brand-400 hover:shadow-md">
            <span class="block text-base font-extrabold text-ink-900 group-hover:text-brand-700">Find work in your area</span>
            <span class="mt-1 block text-sm text-ink-500">Search every update by UC, block, department or date.</span>
            <span class="mt-3 inline-block text-sm font-bold text-brand-700">Advanced Search →</span>
        </a>
        <a href="https://taleemcard.tmcgulberg.com/" target="_blank" rel="noopener" class="group rounded-xl border border-ink-200 bg-white p-5 transition hover:border-brand-400 hover:shadow-md">
            <span class="block text-base font-extrabold text-ink-900 group-hover:text-brand-700">Taleem Card Portal</span>
            <span class="mt-1 block text-sm text-ink-500">Register, check your status or download your education card.</span>
            <span class="mt-3 inline-block text-sm font-bold text-brand-700">Open portal →</span>
        </a>
    </div>

    <div class="border-t border-ink-200">
        <div class="page-shell flex flex-col items-center justify-between gap-3 py-6 text-center text-xs font-semibold text-ink-500 sm:flex-row sm:text-left">
            <p>© {{ date('Y') }} Town Municipal Corporation Gulberg, Karachi.</p>
            <nav class="flex flex-wrap items-center justify-center gap-x-5 gap-y-2" aria-label="Footer">
                <a href="{{ route('gulberg360') }}" class="hover:text-brand-700">Gulberg 360</a>
                <a href="{{ route('gallery') }}" class="hover:text-brand-700">Gallery</a>
                <a href="{{ route('complaint.centre') }}" class="hover:text-brand-700">Complaint Centre</a>
                <a href="{{ route('advance-search') }}" class="hover:text-brand-700">Advance Search</a>
            </nav>
        </div>
    </div>
</footer>
