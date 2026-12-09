@extends('layouts.admin')

@section('title', $update->exists ? 'Edit update' : 'New update')
@section('header_title', $update->exists ? 'Edit update' : 'New update')

@section('content')
    <div class="max-w-3xl">
        <h1 class="text-lg font-extrabold text-ink-900">{{ $update->exists ? 'Edit update' : 'New update' }}</h1>

        <form action="{{ $update->exists ? route('admin.updates.update', $update) : route('admin.updates.store') }}"
              method="POST" class="mt-4 space-y-5 rounded-xl border border-ink-200 bg-white p-6">
            @csrf
            @if($update->exists) @method('PUT') @endif

            <div>
                <label class="field-label" for="title_en">Title (English) <span class="text-red-600">*</span></label>
                <input id="title_en" type="text" name="title_en" value="{{ old('title_en', $update->title_en) }}" required class="field-input">
                @error('title_en')<p class="mt-1 text-xs font-semibold text-red-600">{{ $message }}</p>@enderror
            </div>

            <div>
                <label class="field-label" for="title_ur">Title (Urdu) <span class="text-red-600">*</span></label>
                <input id="title_ur" type="text" name="title_ur" dir="rtl" value="{{ old('title_ur', $update->title_ur) }}" required class="field-input urdu">
                @error('title_ur')<p class="mt-1 text-xs font-semibold text-red-600">{{ $message }}</p>@enderror
            </div>

            <div class="grid gap-4 sm:grid-cols-2">
                <div>
                    <label class="field-label" for="excerpt_en">Excerpt (English)</label>
                    <textarea id="excerpt_en" name="excerpt_en" rows="2" class="field-input">{{ old('excerpt_en', $update->excerpt_en) }}</textarea>
                </div>
                <div>
                    <label class="field-label" for="excerpt_ur">Excerpt (Urdu)</label>
                    <textarea id="excerpt_ur" name="excerpt_ur" dir="rtl" rows="2" class="field-input urdu">{{ old('excerpt_ur', $update->excerpt_ur) }}</textarea>
                </div>
            </div>

            <div class="grid gap-4 sm:grid-cols-2">
                <div>
                    <label class="field-label" for="body_en">Body (English)</label>
                    <textarea id="body_en" name="body_en" rows="8" class="field-input">{{ old('body_en', $update->body_en) }}</textarea>
                </div>
                <div>
                    <label class="field-label" for="body_ur">Body (Urdu)</label>
                    <textarea id="body_ur" name="body_ur" dir="rtl" rows="8" class="field-input urdu">{{ old('body_ur', $update->body_ur) }}</textarea>
                </div>
            </div>

            <div class="grid gap-4 sm:grid-cols-2 lg:grid-cols-4">
                <div>
                    <label class="field-label" for="category_id">Department <span class="text-red-600">*</span></label>
                    <select id="category_id" name="category_id" required class="field-input">
                        <option value="">Choose…</option>
                        @foreach($categories as $category)
                            <option value="{{ $category->id }}" @selected(old('category_id', $update->category_id) == $category->id)>{{ $category->name }}</option>
                        @endforeach
                    </select>
                    @error('category_id')<p class="mt-1 text-xs font-semibold text-red-600">{{ $message }}</p>@enderror
                </div>
                <div>
                    <label class="field-label" for="block_no">Block</label>
                    <select id="block_no" name="block_no" class="field-input">
                        <option value="">—</option>
                        @for($i = 1; $i <= 22; $i++)
                            <option value="{{ $i }}" @selected(old('block_no', $update->block_no) == $i)>Block {{ $i }}</option>
                        @endfor
                    </select>
                </div>
                <div>
                    <label class="field-label" for="photo_count">Photos count</label>
                    <input id="photo_count" type="number" name="photo_count" min="0" max="100" value="{{ old('photo_count', $update->photo_count ?? 0) }}" class="field-input">
                </div>
                <div>
                    <label class="field-label" for="published_at">Published date <span class="text-red-600">*</span></label>
                    <input id="published_at" type="date" name="published_at" value="{{ old('published_at', optional($update->published_at)->format('Y-m-d') ?? date('Y-m-d')) }}" required class="field-input">
                    @error('published_at')<p class="mt-1 text-xs font-semibold text-red-600">{{ $message }}</p>@enderror
                </div>
            </div>

            <div>
                <span class="field-label">Union committees</span>
                <div class="grid grid-cols-2 gap-2 sm:grid-cols-4">
                    @foreach($unionCommittees as $uc)
                        <label class="flex items-center gap-2 rounded-lg border border-ink-200 px-3 py-2 text-xs font-bold text-ink-600">
                            <input type="checkbox" name="union_committees[]" value="{{ $uc->id }}"
                                   class="rounded border-ink-300 text-brand-600 focus:ring-brand-500"
                                   @checked(in_array($uc->id, old('union_committees', $update->unionCommittees->pluck('id')->toArray())))>
                            UC {{ $uc->uc_no }}
                        </label>
                    @endforeach
                </div>
            </div>

            <div>
                <span class="field-label">Status</span>
                <div class="flex gap-4">
                    <label class="flex items-center gap-2 text-sm font-bold text-ink-700">
                        <input type="radio" name="status" value="published" @checked(old('status', $update->status ?? 'published') === 'published')> Published
                    </label>
                    <label class="flex items-center gap-2 text-sm font-bold text-ink-700">
                        <input type="radio" name="status" value="draft" @checked(old('status', $update->status) === 'draft')> Draft
                    </label>
                </div>
                @error('status')<p class="mt-1 text-xs font-semibold text-red-600">{{ $message }}</p>@enderror
            </div>

            <div class="flex gap-3 border-t border-ink-200 pt-5">
                <button type="submit" class="btn-brand">{{ $update->exists ? 'Save changes' : 'Publish update' }}</button>
                <a href="{{ route('admin.updates.index') }}" class="btn-outline">Cancel</a>
            </div>
        </form>
    </div>
@endsection
