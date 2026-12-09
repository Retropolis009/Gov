@extends('layouts.admin')

@section('title', 'Complaints')
@section('header_title', 'Complaints')

@section('content')
    <h1 class="text-lg font-extrabold text-ink-900">Complaints</h1>

    {{-- Filters --}}
    <form action="{{ route('admin.complaints.index') }}" method="GET" class="mt-4 flex flex-wrap items-end gap-3 rounded-xl border border-ink-200 bg-white p-4">
        <div class="min-w-48 flex-1">
            <label class="field-label" for="c-q">Search</label>
            <input id="c-q" type="search" name="q" value="{{ request('q') }}" placeholder="Ticket, name, mobile, address…" class="field-input">
        </div>
        <div>
            <label class="field-label" for="c-status">Status</label>
            <select id="c-status" name="status" class="field-input">
                <option value="">All</option>
                @foreach($statuses as $value => $label)
                    <option value="{{ $value }}" @selected(request('status') === $value)>{{ $label }}</option>
                @endforeach
            </select>
        </div>
        <div>
            <label class="field-label" for="c-block">Block</label>
            <select id="c-block" name="block" class="field-input">
                <option value="">All</option>
                @for($i = 1; $i <= 22; $i++)
                    <option value="{{ $i }}" @selected(request('block') == $i)>Block {{ $i }}</option>
                @endfor
            </select>
        </div>
        <button type="submit" class="btn-outline">Filter</button>
    </form>

    <div class="mt-4 overflow-x-auto rounded-xl border border-ink-200 bg-white">
        <table class="w-full min-w-[760px] text-left text-sm">
            <thead class="bg-ink-50 text-xs font-bold tracking-wide text-ink-500 uppercase">
                <tr>
                    <th class="px-4 py-3">Ticket</th>
                    <th class="px-4 py-3">Complainant</th>
                    <th class="px-4 py-3">Problem</th>
                    <th class="px-4 py-3">Block</th>
                    <th class="px-4 py-3">Filed</th>
                    <th class="px-4 py-3">Status</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-ink-100">
                @forelse($complaints as $complaint)
                    <tr class="hover:bg-ink-50">
                        <td class="px-4 py-3">
                            <a href="{{ route('admin.complaints.show', $complaint) }}" class="font-mono font-bold text-brand-700 hover:underline">{{ $complaint->ticket_no }}</a>
                        </td>
                        <td class="px-4 py-3">
                            <span class="block font-bold text-ink-800">{{ $complaint->name }}</span>
                            <span class="block text-xs text-ink-500">{{ $complaint->mobile }}</span>
                        </td>
                        <td class="px-4 py-3 text-ink-600">{{ $complaint->problem_type }}</td>
                        <td class="px-4 py-3 text-ink-600">{{ $complaint->block_no }}</td>
                        <td class="px-4 py-3 text-ink-500">{{ $complaint->created_at->format('d M Y') }}</td>
                        <td class="px-4 py-3">
                            <span class="rounded-full px-2.5 py-0.5 text-xs font-bold
                                @switch($complaint->status)
                                    @case('new') bg-brand-100 text-brand-800 @break
                                    @case('in_progress') bg-amber-100 text-amber-800 @break
                                    @case('resolved') bg-emerald-100 text-emerald-800 @break
                                    @default bg-ink-100 text-ink-600
                                @endswitch">{{ $complaint->statusLabel() }}</span>
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="6" class="px-4 py-8 text-center text-ink-400">No complaints found.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <div class="mt-4">{{ $complaints->links() }}</div>
@endsection
