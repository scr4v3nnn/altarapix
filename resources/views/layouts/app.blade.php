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
    <meta name="description" content="{{ $description ?? 'AltaraPix — Galeri & database foto pesawat virtual. Pixels in the Clouds.' }}">
    <link rel="canonical" href="{{ url()->current() }}">
    <link rel="icon" type="image/png" href="{{ asset('favicon.png') }}">

    <meta property="og:site_name" content="AltaraPix">
    @isset($meta)
        {{ $meta }}
    @else
        <meta property="og:type" content="website">
        <meta property="og:title" content="{{ $title ?? 'AltaraPix' }}">
        <meta property="og:description" content="{{ $description ?? 'AltaraPix — Galeri & database foto pesawat virtual. Pixels in the Clouds.' }}">
        <meta property="og:image" content="{{ asset('images/og-default.png') }}">
        <meta property="og:url" content="{{ url()->current() }}">
        <meta name="twitter:card" content="summary_large_image">
        <meta name="twitter:title" content="{{ $title ?? 'AltaraPix' }}">
        <meta name="twitter:description" content="{{ $description ?? 'AltaraPix — Galeri & database foto pesawat virtual. Pixels in the Clouds.' }}">
        <meta name="twitter:image" content="{{ asset('images/og-default.png') }}">
    @endisset

    <!-- Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Caveat:wght@600;700&family=Patrick+Hand&family=Special+Elite&display=swap" rel="stylesheet">

    <!-- Leaflet -->
    <link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css" />
    <script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"></script>

    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="font-sans text-gray-200">
    <div class="flex min-h-screen flex-col pb-16 md:pb-0">
        @include('layouts.navigation')

        <main class="flex-1">
            {{ $slot }}
        </main>

        <footer class="mt-12 border-t border-gray-800 bg-ink-900">
            <div class="mx-auto grid max-w-7xl grid-cols-2 gap-8 px-4 py-10 sm:px-6 md:grid-cols-3 lg:px-8">
                {{-- Brand --}}
                <div class="col-span-2 md:col-span-1">
                    <a href="{{ route('home') }}" class="inline-flex items-center gap-2">
                        <svg class="h-6 w-6 text-cyan-400" viewBox="0 0 24 24" fill="currentColor"><path d="M21.5 15.5v-2l-8.5-5V3.5A1.5 1.5 0 0011.5 2a1.5 1.5 0 00-1.5 1.5v5l-8.5 5v2l8.5-2.5v5.5l-2 1.5V21l3.5-1 3.5 1v-1.5l-2-1.5V13l8.5 2.5z"/></svg>
                        <span class="relative inline-block font-display text-2xl font-bold leading-none text-fg">Altara<span class="text-cyan-400">Pix</span><x-event-hat class="-right-1.5 -top-1.5 -z-10 h-6 w-7 rotate-[12deg]" /></span>
                    </a>
                    <p class="mt-2 font-mono text-xs text-cyan-400/80">Pixels in the Clouds.</p>
                    <p class="mt-1 text-sm text-gray-400">Galeri &amp; database foto pesawat virtual.</p>
                    <p class="mt-4 text-xs text-gray-600">&copy; {{ date('Y') }} AltaraPix</p>
                    @if (event_theme())
                        <p class="mt-1 font-display text-xl text-cyan-400">{{ event_setting('greeting') }}</p>
                    @endif
                </div>

                {{-- Jelajahi --}}
                <div>
                    <h3 class="text-sm font-semibold text-gray-300">Jelajahi</h3>
                    <ul class="mt-3 space-y-2 text-sm text-gray-400">
                        <li><a href="{{ route('feed') }}" class="hover:text-cyan-400">Feed</a></li>
                        <li><a href="{{ route('explore') }}" class="hover:text-cyan-400">Explore</a></li>
                        <li><a href="{{ route('home') }}" class="hover:text-cyan-400">Galeri</a></li>
                        <li><a href="{{ route('photos.create') }}" class="hover:text-cyan-400">Upload Foto</a></li>
                    </ul>
                </div>

                {{-- Komunitas --}}
                <div>
                    <h3 class="text-sm font-semibold text-gray-300">Komunitas</h3>
                    <ul class="mt-3 space-y-2 text-sm text-gray-400">
                        <li>
                            <a href="https://discord.gg/XpQk9EUz" target="_blank" rel="noopener" class="inline-flex items-center gap-2 hover:text-cyan-400">
                                <svg class="h-4 w-4" fill="currentColor" viewBox="0 0 24 24"><path d="M20.317 4.369a19.79 19.79 0 00-4.885-1.515.074.074 0 00-.079.037c-.21.375-.444.864-.608 1.25a18.27 18.27 0 00-5.487 0 12.64 12.64 0 00-.617-1.25.077.077 0 00-.079-.037A19.736 19.736 0 003.677 4.37a.07.07 0 00-.032.027C.533 9.046-.32 13.58.099 18.057a.082.082 0 00.031.057 19.9 19.9 0 005.993 3.03.078.078 0 00.084-.028c.462-.63.874-1.295 1.226-1.994a.076.076 0 00-.041-.106 13.107 13.107 0 01-1.872-.892.077.077 0 01-.008-.128c.126-.094.252-.192.372-.291a.074.074 0 01.077-.01c3.928 1.793 8.18 1.793 12.062 0a.074.074 0 01.078.01c.12.099.246.198.373.292a.077.077 0 01-.006.127 12.3 12.3 0 01-1.873.892.077.077 0 00-.041.107c.36.698.772 1.362 1.225 1.993a.076.076 0 00.084.028 19.84 19.84 0 006.002-3.03.077.077 0 00.032-.054c.5-5.177-.838-9.674-3.549-13.66a.061.061 0 00-.031-.03zM8.02 15.331c-1.182 0-2.157-1.085-2.157-2.419 0-1.333.956-2.419 2.157-2.419 1.21 0 2.176 1.096 2.157 2.42 0 1.333-.956 2.418-2.157 2.418zm7.975 0c-1.183 0-2.157-1.085-2.157-2.419 0-1.333.955-2.419 2.157-2.419 1.21 0 2.176 1.096 2.157 2.42 0 1.333-.946 2.418-2.157 2.418z"/></svg>
                                Discord Developer
                            </a>
                        </li>
                        <li><a href="{{ route('about') }}#support" class="hover:text-cyan-400">Support AltaraPix</a></li>
                        <li><a href="{{ route('about') }}" class="hover:text-cyan-400">Tentang AltaraPix</a></li>
                    </ul>
                </div>
            </div>
        </footer>

        @include('layouts.bottom-nav')
    </div>

    <x-toast />

    @stack('scripts')
</body>
</html>
