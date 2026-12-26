<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}"@if (event_theme()) data-event="{{ event_theme() }}"@endif>
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, viewport-fit=cover">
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

    <title>{{ $title ?? 'Feed | AltaraPix' }}</title>
    <meta name="description" content="{{ $description ?? 'Feed foto virtual aviation di AltaraPix — Pixels in the Clouds.' }}">
    <link rel="canonical" href="{{ url()->current() }}">
    <link rel="icon" type="image/png" href="{{ asset('favicon.png') }}">
    <meta property="og:site_name" content="AltaraPix">
    <meta property="og:type" content="website">
    <meta property="og:title" content="{{ $title ?? 'Feed | AltaraPix' }}">
    <meta property="og:description" content="{{ $description ?? 'Feed foto virtual aviation di AltaraPix — Pixels in the Clouds.' }}">
    <meta property="og:image" content="{{ asset('images/og-default.png') }}">
    <meta property="og:url" content="{{ url()->current() }}">
    <meta name="twitter:card" content="summary_large_image">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Caveat:wght@600;700&family=Patrick+Hand&family=Special+Elite&display=swap" rel="stylesheet">

    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-ink-950 font-sans text-gray-200 antialiased">
    {{ $slot }}

    <x-toast />
    @stack('scripts')
</body>
</html>
