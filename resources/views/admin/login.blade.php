<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <meta name="robots" content="noindex, nofollow">
    <title>Login – TMC Gulberg Admin</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="flex min-h-screen items-center justify-center bg-ink-900 p-4">
    <div class="w-full max-w-sm">
        <div class="mb-6 text-center text-white">
            <span class="blank-media mx-auto h-14 w-14 rounded-xl" aria-hidden="true"></span>
            <p class="mt-3 text-lg font-extrabold">Town Municipal Corporation Gulberg</p>
            <p class="text-sm font-semibold text-ink-400">Admin panel</p>
        </div>

        <form action="{{ route('admin.login.submit') }}" method="POST" class="space-y-4 rounded-2xl bg-white p-6 shadow-xl">
            @csrf

            @if($errors->any())
                <div class="rounded-lg border border-red-200 bg-red-50 px-4 py-3 text-sm font-semibold text-red-700">
                    {{ $errors->first() }}
                </div>
            @endif

            <div>
                <label class="field-label" for="email">Email</label>
                <input id="email" type="email" name="email" value="{{ old('email') }}" required autofocus class="field-input">
            </div>
            <div>
                <label class="field-label" for="password">Password</label>
                <input id="password" type="password" name="password" required class="field-input">
            </div>
            <label class="flex items-center gap-2 text-sm font-semibold text-ink-600">
                <input type="checkbox" name="remember" value="1" class="rounded border-ink-300 text-brand-600 focus:ring-brand-500">
                Remember me
            </label>

            <button type="submit" class="btn-brand w-full">Sign in</button>
        </form>

        <p class="mt-4 text-center text-xs font-semibold text-ink-500">
            <a href="{{ route('home') }}" class="hover:text-brand-400">← Back to tmcgulberg.com</a>
        </p>
    </div>
</body>
</html>
