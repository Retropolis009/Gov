@extends('layouts.admin')

@section('title', 'Updates')
@section('header_title', 'Updates')

@section('content')
    <div class="flex flex-wrap items-center justify-between gap-3">
        <h1 class="text-lg font-extrabold text-ink-900">Updates</h1>
        <a href="{{ route('admin.updates.create') }}" class="btn-brand">+ New update</a>
    </div>

    {{-- Filters --}}
    <form action="{{ route('admin.updates.index') }}" method="GET" class="mt-4 flex flex-wrap items-end gap-3 rounded-xl border border-ink-200 bg-white p-4">
        <div class="min-w-48 flex-1">
            <label class="field-label" for="u-q">Keyword</label>
            <input id="u-q" type="search" name="q" value="{{ request('q') }}" placeholder="Title or slug…" class="field-input">
        </div>
        <div>
            <label class="field-label" for="u-status">Status</label>
            <select id="u-status" name="status" class="field-input">
                <option value="">All</option>
                <option value="published" @selected(request('status') === 'published')>Published</option>
                <option value="draft" @selected(request('status') === 'draft')>Draft</option>
            </select>
        </div>
        <div>
            <label class="field-label" for="u-category">Department</label>
            <select id="u-category" name="category" class="field-input">
                <option value="">All</option>
                @foreach($categories as $category)
                    <option value="{{ $category->id }}" @selected(request('category') == $category->id)>{{ $category->name }}</option>
                @endforeach
            </select>
        </div>
        <button type="submit" class="btn-outline">Filter</button>
    </form>

    <div class="mt-4 overflow-x-auto rounded-xl border border-ink-200 bg-white">
        <table class="w-full min-w-[720px] text-left text-sm">
            <thead class="bg-ink-50 text-xs font-bold tracking-wide text-ink-500 uppercase">
                <tr>
                    <th class="px-4 py-3">Title</th>
                    <th class="px-4 py-3">Department</th>
                    <th class="px-4 py-3">Block</th>
                    <th class="px-4 py-3">Date</th>
                    <th class="px-4 py-3">Status</th>
                    <th class="px-4 py-3 text-right">Actions</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-ink-100">
                @forelse($updates as $update)
                    <tr class="hover:bg-ink-50">
                        <td class="max-w-sm px-4 py-3">
                            <a href="{{ route('updates.show', $update->slug) }}" target="_blank" class="block truncate font-bold text-ink-900 hover:text-brand-700">{{ $update->title_en }}</a>
                            <span dir="rtl" class="urdu block truncate text-xs text-ink-500">{{ $update->title_ur }}</span>
                        </td>
                        <td class="px-4 py-3 text-ink-600">{{ $update->category?->name ?? '—' }}</td>
                        <td class="px-4 py-3 text-ink-600">{{ $update->block_no ? 'Block '.$update->block_no : '—' }}</td>
                        <td class="px-4 py-3 text-ink-600">{{ $update->display_date }}</td>
                        <td class="px-4 py-3">
                            <span class="rounded-full px-2.5 py-0.5 text-xs font-bold {{ $update->status === 'published' ? 'bg-brand-100 text-brand-800' : 'bg-ink-100 text-ink-600' }}">{{ ucfirst($update->status) }}</span>
                        </td>
                        <td class="px-4 py-3 text-right">
                            <a href="{{ route('admin.updates.edit', $update) }}" class="font-bold text-brand-700 hover:underline">Edit</a>
                            <form action="{{ route('admin.updates.destroy', $update) }}" method="POST" class="ml-3 inline"
                                  onsubmit="return confirm('Delete this update?')">
                                @csrf @method('DELETE')
                                <button type="submit" class="font-bold text-red-600 hover:underline">Delete</button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="6" class="px-4 py-8 text-center text-ink-400">No updates found.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <div class="mt-4">{{ $updates->links() }}</div>
@endsection
