@extends('layouts.app')

@section('title', 'Page not found – Town Municipal Corporation Gulberg')

@section('content')
    <section class="page-shell flex flex-col items-center py-24 text-center">
        <p class="text-6xl font-extrabold text-brand-600">404</p>
        <h1 class="mt-4 text-2xl font-extrabold text-ink-900">Page not found</h1>
        <p dir="rtl" class="urdu mt-2 text-base text-ink-600">صفحہ موجود نہیں</p>
        <div class="mt-8 flex flex-wrap justify-center gap-3">
            <a href="{{ route('home') }}" class="btn-brand">Back to home</a>
            <a href="{{ route('gulberg360') }}" class="btn-outline">Search updates</a>
        </div>
    </section>
@endsection
