@extends('layouts.admin')

@section('title', 'Complaint '.$complaint->ticket_no)
@section('header_title', 'Complaint '.$complaint->ticket_no)

@section('content')
    <div class="grid max-w-5xl gap-6 lg:grid-cols-3">
        {{-- Details --}}
        <section class="lg:col-span-2">
            <div class="rounded-xl border border-ink-200 bg-white p-6">
                <div class="flex flex-wrap items-center justify-between gap-3">
                    <p class="font-mono text-base font-extrabold text-ink-900">{{ $complaint->ticket_no }}</p>
                    <span class="rounded-full px-3 py-1 text-xs font-bold
                        @switch($complaint->status)
                            @case('new') bg-brand-100 text-brand-800 @break
                            @case('in_progress') bg-amber-100 text-amber-800 @break
                            @case('resolved') bg-emerald-100 text-emerald-800 @break
                            @default bg-ink-100 text-ink-600
                        @endswitch">{{ $complaint->statusLabel() }}</span>
                </div>

                <dl class="mt-5 divide-y divide-ink-100 text-sm">
                    <div class="flex justify-between gap-4 py-2.5"><dt class="font-semibold text-ink-500">Name</dt><dd class="font-bold text-ink-900">{{ $complaint->name }}</dd></div>
                    <div class="flex justify-between gap-4 py-2.5"><dt class="font-semibold text-ink-500">Mobile</dt><dd class="font-bold text-ink-900">{{ $complaint->mobile }}</dd></div>
                    <div class="flex justify-between gap-4 py-2.5"><dt class="font-semibold text-ink-500">Problem type</dt><dd class="font-bold text-ink-900">{{ $complaint->problem_type }}</dd></div>
                    <div class="flex justify-between gap-4 py-2.5"><dt class="font-semibold text-ink-500">Block</dt><dd class="font-bold text-ink-900">Block {{ $complaint->block_no }}</dd></div>
                    <div class="flex justify-between gap-4 py-2.5"><dt class="font-semibold text-ink-500">Union Committee</dt><dd class="font-bold text-ink-900">{{ $complaint->unionCommittee ? 'UC '.$complaint->unionCommittee->uc_no.' '.$complaint->unionCommittee->name : "I don't know" }}</dd></div>
                    <div class="flex justify-between gap-4 py-2.5"><dt class="font-semibold text-ink-500">Address</dt><dd class="text-right font-bold text-ink-900">{{ $complaint->address }}</dd></div>
                    <div class="flex justify-between gap-4 py-2.5"><dt class="font-semibold text-ink-500">Filed</dt><dd class="font-bold text-ink-900">{{ $complaint->created_at->format('d M Y, H:i') }}</dd></div>
                    @if($complaint->resolved_at)
                        <div class="flex justify-between gap-4 py-2.5"><dt class="font-semibold text-ink-500">Resolved</dt><dd class="font-bold text-ink-900">{{ $complaint->resolved_at->format('d M Y, H:i') }}</dd></div>
                    @endif
                </dl>

                <div class="mt-5">
                    <p class="text-xs font-bold tracking-wide text-ink-400 uppercase">Description</p>
                    <p class="mt-2 rounded-lg bg-ink-50 p-4 text-sm leading-relaxed text-ink-700">{{ $complaint->description }}</p>
                </div>

                @if($complaint->photo_path)
                    <div class="mt-5">
                        <p class="text-xs font-bold tracking-wide text-ink-400 uppercase">Photo</p>
                        {{-- media left blank --}}
                        <span class="blank-media mt-2 block aspect-video max-w-md rounded-lg" aria-hidden="true"></span>
                    </div>
                @endif
            </div>
        </section>

        {{-- Status update --}}
        <section>
            <form action="{{ route('admin.complaints.status', $complaint) }}" method="POST" class="space-y-4 rounded-xl border border-ink-200 bg-white p-6">
                @csrf
                @method('PATCH')

                <h2 class="text-sm font-extrabold tracking-wide text-ink-700 uppercase">Update status</h2>

                <div>
                    <label class="field-label" for="status">Status</label>
                    <select id="status" name="status" class="field-input">
                        @foreach($statuses as $value => $label)
                            <option value="{{ $value }}" @selected($complaint->status === $value)>{{ $label }}</option>
                        @endforeach
                    </select>
                </div>

                <div>
                    <label class="field-label" for="admin_notes">Internal notes</label>
                    <textarea id="admin_notes" name="admin_notes" rows="5" class="field-input" placeholder="What was done…">{{ old('admin_notes', $complaint->admin_notes) }}</textarea>
                    @error('admin_notes')<p class="mt-1 text-xs font-semibold text-red-600">{{ $message }}</p>@enderror
                </div>

                <button type="submit" class="btn-brand w-full">Save</button>
            </form>

            @if($complaint->admin_notes)
                <div class="mt-4 rounded-xl border border-ink-200 bg-ink-50 p-4 text-sm text-ink-600">
                    <p class="text-xs font-bold tracking-wide text-ink-400 uppercase">Last note</p>
                    <p class="mt-1.5 leading-relaxed">{{ $complaint->admin_notes }}</p>
                </div>
            @endif

            <a href="{{ route('admin.complaints.index') }}" class="mt-4 inline-block text-sm font-bold text-brand-700 hover:underline">← Back to inbox</a>
        </section>
    </div>
@endsection
