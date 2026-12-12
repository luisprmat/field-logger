<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" class="h-full">
<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <meta http-equiv="X-UA-Compatible" content="ie=edge" />
    <title>{{ $title ?? config('app.name') }}</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="min-h-full bg-gray-950 text-gray-100">
    <header class="flex items-center justify-between border-b border-white/10 px-4 py-3">
        <h1 class="font-semibold">
            <a href="{{ route('meters.index') }}">Field Logger</a>
        </h1>
    </header>
    <main class="p-4">
        @if (session('status'))
            <div class="mb-4 rounded-md border border-emerald-700 bg-emerald-700/30 p-2">{{ session('status') }}</div>
        @endif
        <div class="prose mx-auto p-6 text-center">
        <h1 class="mb-4 text-lg font-semibold">{{ __("You're Offline") }}</h1>
        <p class="text-white/70">
            {{ __("We can't reach the network right now. Try again when you're back online.") }}
        </p>
    </div>
    </main>
</body>
</html>

