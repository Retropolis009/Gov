@extends('layouts.admin')

@section('title', 'Departments')
@section('header_title', 'Departments')

@section('content')
    <div class="grid max-w-5xl gap-6 lg:grid-cols-3">
        <section class="lg:col-span-2">
            <h1 class="text-lg font-extrabold text-ink-900">Departments</h1>

            <ul class="mt-4 divide-y divide-ink-100 overflow-hidden rounded-xl border border-ink-200 bg-white">
                @foreach($categories as $category)
                    <li class="flex flex-wrap items-center gap-3 p-4">
                        <form action="{{ route('admin.categories.update', $category) }}" method="POST" class="flex flex-1 flex-wrap items-end gap-3">
                            @csrf
                            @method('PUT')
                            <div class="min-w-40 flex-1">
                                <label class="field-label" for="name-{{ $category->id }}">Name (English)</label>
                                <input id="name-{{ $category->id }}" type="text" name="name" value="{{ old('name.'.$category->id, $category->name) }}" class="field-input">
                            </div>
                            <div class="min-w-40 flex-1">
                                <label class="field-label" for="name_ur-{{ $category->id }}">Name (Urdu)</label>
                                <input id="name_ur-{{ $category->id }}" type="text" name="name_ur" dir="rtl" value="{{ old('name_ur.'.$category->id, $category->name_ur) }}" class="field-input urdu">
                            </div>
                            <span class="rounded-lg bg-ink-100 px-3 py-2.5 text-xs font-bold text-ink-600">{{ $category->updates_count }} updates</span>
                            <button type="submit" class="btn-outline py-2">Save</button>
                        </form>
                        <form action="{{ route('admin.categories.destroy', $category) }}" method="POST" onsubmit="return confirm('Delete this department?')">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="text-sm font-bold text-red-600 hover:underline">Delete</button>
                        </form>
                    </li>
                @endforeach
            </ul>
        </section>

        <section>
            <h2 class="text-base font-extrabold text-ink-900">Add department</h2>
            <form action="{{ route('admin.categories.store') }}" method="POST" class="mt-3 space-y-4 rounded-xl border border-ink-200 bg-white p-5">
                @csrf
                <div>
                    <label class="field-label" for="new-name">Name (English)</label>
                    <input id="new-name" type="text" name="name" required class="field-input">
                </div>
                <div>
                    <label class="field-label" for="new-name_ur">Name (Urdu)</label>
                    <input id="new-name_ur" type="text" name="name_ur" dir="rtl" required class="field-input urdu">
                </div>
                @error('name')<p class="text-xs font-semibold text-red-600">{{ $message }}</p>@enderror
                @error('name_ur')<p class="text-xs font-semibold text-red-600">{{ $message }}</p>@enderror
                <button type="submit" class="btn-brand w-full">Add department</button>
            </form>
        </section>
    </div>
@endsection
