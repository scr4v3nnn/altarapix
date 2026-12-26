<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}"@if (event_theme()) data-event="{{ event_theme() }}"@endif>
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <script>
        (function () {
            try {
                var t = localStorage.getItem('altarapix-theme');
                document.documentElement.setAttribute('data-theme', t === 'dark' ? 'dark' : 'light');
            } catch (e) {
                document.documentElement.setAttribute('data-theme', 'light');
            }
        })();
    </script>

    <title>{{ $title ?? config('app.name', 'AltaraPix') }}</title>
    <meta name="description" content="{{ $description ?? 'Masuk atau daftar ke AltaraPix — galeri & database foto pesawat virtual.' }}">

    <link rel="icon" type="image/png" href="{{ asset('favicon.png') }}">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Caveat:wght@600;700&family=Patrick+Hand&family=Special+Elite&display=swap" rel="stylesheet">

    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="font-sans text-gray-200">
    <div class="fixed right-4 top-4 z-50">
        <x-theme-toggle />
    </div>
    <div class="flex min-h-screen flex-col items-center justify-center bg-ink-950 px-4 py-10">
        <a href="{{ route('home') }}" class="mb-8 flex items-center gap-2">
            <svg class="h-7 w-7 text-cyan-400" viewBox="0 0 24 24" fill="currentColor">
                <path d="M21.5 15.5v-2l-8.5-5V3.5A1.5 1.5 0 0011.5 2a1.5 1.5 0 00-1.5 1.5v5l-8.5 5v2l8.5-2.5v5.5l-2 1.5V21l3.5-1 3.5 1v-1.5l-2-1.5V13l8.5 2.5z"/>
            </svg>
            <span class="relative inline-block font-display text-3xl font-bold text-fg">Altara<span class="text-cyan-400">Pix</span><x-event-hat class="-right-2 -top-2 -z-10 h-7 w-8 rotate-[12deg]" /></span>
        </a>

        <div class="card w-full max-w-md p-6 sm:p-8">
            {{ $slot }}
        </div>
    </div>

    <x-toast />
</body>
</html>
