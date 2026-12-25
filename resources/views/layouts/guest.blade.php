<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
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
            <span class="font-display text-3xl font-bold text-fg">Altara<span class="text-cyan-400">Pix</span></span>
        </a>

        <div class="card w-full max-w-md p-6 sm:p-8">
            {{ $slot }}
        </div>
    </div>

    <x-toast />
</body>
</html>
