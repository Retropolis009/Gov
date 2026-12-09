@extends('layouts.admin')

@section('title', 'Dashboard')
@section('header_title', 'Dashboard')

@section('content')
    <div class="grid gap-4 sm:grid-cols-2 lg:grid-cols-4">
        <div class="rounded-xl border border-ink-200 bg-white p-5">
            <p class="text-xs font-bold tracking-wide text-ink-400 uppercase">Updates published</p>
            <p class="mt-2 text-3xl font-extrabold text-ink-900">{{ $publishedCount }}</p>
            <p class="mt-1 text-xs font-semibold text-ink-500">{{ $draftCount }} draft(s) · {{ $updatesCount }} total</p>
        </div>
        <div class="rounded-xl border border-ink-200 bg-white p-5">
            <p class="text-xs font-bold tracking-wide text-ink-400 uppercase">Complaints — new</p>
            <p class="mt-2 text-3xl font-extrabold text-brand-600">{{ $newComplaints }}</p>
            <p class="mt-1 text-xs font-semibold text-ink-500">{{ $complaintsCount }} total</p>
        </div>
        <div class="rounded-xl border border-ink-200 bg-white p-5">
            <p class="text-xs font-bold tracking-wide text-ink-400 uppercase">In progress</p>
            <p class="mt-2 text-3xl font-extrabold text-amber-600">{{ $inProgress }}</p>
        </div>
        <div class="rounded-xl border border-ink-200 bg-white p-5">
            <p class="text-xs font-bold tracking-wide text-ink-400 uppercase">Resolved</p>
            <p class="mt-2 text-3xl font-extrabold text-emerald-600">{{ $resolved }}</p>
        </div>
    </div>

    <div class="mt-6 grid gap-6 lg:grid-cols-3">
        {{-- Recent complaints --}}
        <section class="lg:col-span-2">
            <div class="flex items-center justify-between">
                <h2 class="text-base font-extrabold text-ink-900">Recent complaints</h2>
                <a href="{{ route('admin.complaints.index') }}" class="text-sm font-bold text-brand-700 hover:underline">View all →</a>
            </div>
            <div class="mt-3 overflow-hidden rounded-xl border border-ink-200 bg-white">
                <table class="w-full text-left text-sm">
                    <thead class="bg-ink-50 text-xs font-bold tracking-wide text-ink-500 uppercase">
                        <tr>
                            <th class="px-4 py-3">Ticket</th>
                            <th class="px-4 py-3">Problem</th>
                            <th class="px-4 py-3">Block</th>
                            <th class="px-4 py-3">Status</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-ink-100">
                        @forelse($recentComplaints as $complaint)
                            <tr class="hover:bg-ink-50">
                                <td class="px-4 py-3">
                                    <a href="{{ route('admin.complaints.show', $complaint) }}" class="font-mono font-bold text-brand-700 hover:underline">{{ $complaint->ticket_no }}</a>
                                </td>
                                <td class="px-4 py-3 font-semibold text-ink-700">{{ $complaint->problem_type }}</td>
                                <td class="px-4 py-3 text-ink-500">{{ $complaint->block_no }}</td>
                                <td class="px-4 py-3">
                                    <span class="rounded-full bg-ink-100 px-2.5 py-0.5 text-xs font-bold text-ink-600">{{ $complaint->statusLabel() }}</span>
                                </td>
                            </tr>
                        @empty
                            <tr><td colspan="4" class="px-4 py-6 text-center text-ink-400">No complaints yet.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </section>

        {{-- Departments --}}
        <section>
            <div class="flex items-center justify-between">
                <h2 class="text-base font-extrabold text-ink-900">Departments</h2>
                <a href="{{ route('admin.categories.index') }}" class="text-sm font-bold text-brand-700 hover:underline">Manage →</a>
            </div>
            <ul class="mt-3 divide-y divide-ink-100 overflow-hidden rounded-xl border border-ink-200 bg-white">
                @foreach($categories as $category)
                    <li class="flex items-center justify-between px-4 py-2.5 text-sm">
                        <span class="font-semibold text-ink-700">{{ $category->name }}</span>
                        <span class="font-bold text-ink-500">{{ $category->updates_count }}</span>
                    </li>
                @endforeach
            </ul>
        </section>
    </div>
@endsection
