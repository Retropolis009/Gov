<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <meta name="robots" content="noindex, nofollow">
    <title>@yield('title', 'Admin') – TMC Gulberg</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="min-h-screen bg-ink-100">
    <div class="flex min-h-screen" x-data="{ sidebarOpen: false }">
        {{-- Sidebar --}}
        <aside class="fixed inset-y-0 left-0 z-40 w-64 transform bg-ink-900 text-white transition-transform lg:static lg:translate-x-0"
               :class="sidebarOpen ? 'translate-x-0' : '-translate-x-full'">
            <div class="flex h-16 items-center gap-3 border-b border-white/10 px-5">
                <span class="blank-media h-9 w-9 rounded-lg" aria-hidden="true"></span>
                <div class="leading-tight">
                    <p class="text-sm font-extrabold">TMC Gulberg</p>
                    <p class="text-[11px] font-semibold text-ink-400">Admin panel</p>
                </div>
            </div>
            <nav class="flex flex-col gap-1 p-3 text-sm font-bold" aria-label="Admin">
                <a href="{{ route('admin.dashboard') }}" class="rounded-lg px-3 py-2.5 {{ request()->routeIs('admin.dashboard') ? 'bg-brand-600 text-white' : 'text-ink-300 hover:bg-white/10 hover:text-white' }}">Dashboard</a>
                <a href="{{ route('admin.updates.index') }}" class="rounded-lg px-3 py-2.5 {{ request()->routeIs('admin.updates.*') ? 'bg-brand-600 text-white' : 'text-ink-300 hover:bg-white/10 hover:text-white' }}">Updates</a>
                <a href="{{ route('admin.complaints.index') }}" class="rounded-lg px-3 py-2.5 {{ request()->routeIs('admin.complaints.*') ? 'bg-brand-600 text-white' : 'text-ink-300 hover:bg-white/10 hover:text-white' }}">Complaints</a>
                <a href="{{ route('admin.categories.index') }}" class="rounded-lg px-3 py-2.5 {{ request()->routeIs('admin.categories.*') ? 'bg-brand-600 text-white' : 'text-ink-300 hover:bg-white/10 hover:text-white' }}">Departments</a>
                <a href="{{ route('home') }}" class="mt-4 rounded-lg border border-white/20 px-3 py-2.5 text-center text-ink-300 hover:border-white/40 hover:text-white">← View site</a>
            </nav>
            <form action="{{ route('admin.logout') }}" method="POST" class="p-3">
                @csrf
                <button type="submit" class="w-full rounded-lg bg-white/10 px-3 py-2.5 text-sm font-bold text-ink-200 hover:bg-white/20">Log out</button>
            </form>
        </aside>

        {{-- Main --}}
        <div class="flex min-w-0 flex-1 flex-col">
            <header class="flex h-16 items-center justify-between border-b border-ink-200 bg-white px-4 lg:px-6">
                <button type="button" class="rounded-lg border border-ink-200 p-2 lg:hidden" @click="sidebarOpen = !sidebarOpen" aria-label="Menu">
                    <svg class="h-5 w-5 text-ink-700" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" d="M4 7h16M4 12h16M4 17h16"/></svg>
                </button>
                <p class="text-sm font-bold text-ink-600">@yield('header_title', 'Dashboard')</p>
                <span class="flex items-center gap-2 text-sm font-semibold text-ink-600">
                    <span class="blank-media h-8 w-8 rounded-full" aria-hidden="true"></span>
                    {{ auth()->user()->name ?? 'Admin' }}
                </span>
            </header>

            <main class="flex-1 p-4 lg:p-6">
                @if(session('status'))
                    <div class="mb-4 rounded-lg border border-brand-300 bg-brand-50 px-4 py-3 text-sm font-bold text-brand-800" role="status">
                        {{ session('status') }}
                    </div>
                @endif

                @yield('content')
            </main>
        </div>
    </div>
</body>
</html>
