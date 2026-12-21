@php
    $me = Auth::user();
    $profileUrl = $me
        ? ($me->username ? route('profile.show', $me->username) : route('profile.edit'))
        : route('login');
    $isExplore = request()->routeIs('explore');
    $isFeed = request()->routeIs('feed');
@endphp

<nav class="fixed inset-x-0 bottom-0 z-40 border-t border-gray-800 bg-ink-900/95 backdrop-blur md:hidden" aria-label="Navigasi utama">
    <div class="mx-auto grid max-w-md grid-cols-5 items-end pb-[env(safe-area-inset-bottom)]">
        <a href="{{ route('feed') }}" class="flex flex-col items-center gap-0.5 py-2.5 text-[11px] font-medium {{ $isFeed ? 'text-cyan-400' : 'text-gray-500 hover:text-gray-300' }}">
            <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                <path stroke-linecap="round" stroke-linejoin="round" d="M3 12l9-9 9 9M5 10v10h5v-6h4v6h5V10"/>
            </svg>
            <span>Feed</span>
        </a>

        <a href="{{ route('explore') }}" class="flex flex-col items-center gap-0.5 py-2.5 text-[11px] font-medium {{ $isExplore ? 'text-cyan-400' : 'text-gray-500 hover:text-gray-300' }}">
            <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                <path stroke-linecap="round" stroke-linejoin="round" d="M21 21l-4.35-4.35M17 11a6 6 0 11-12 0 6 6 0 0112 0z"/>
            </svg>
            <span>Explore</span>
        </a>

        <a href="{{ route('photos.create') }}" class="flex flex-col items-center gap-0.5 pb-1.5 pt-1 text-[11px] font-medium text-gray-400">
            <span class="flex h-8 w-8 items-center justify-center rounded-sm bg-cyan-500 text-black shadow-lg shadow-cyan-500/20">
                <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M12 4v16m8-8H4"/>
                </svg>
            </span>
            <span>Upload</span>
        </a>

        <a href="{{ route('notifications.index') }}" class="relative flex flex-col items-center gap-0.5 py-2.5 text-[11px] font-medium {{ request()->routeIs('notifications.*') ? 'text-cyan-400' : 'text-gray-500 hover:text-gray-300' }}">
            <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                <path stroke-linecap="round" stroke-linejoin="round" d="M15 17h5l-1.405-1.405A2.032 2.032 0 0118 14.158V11a6.002 6.002 0 00-4-5.659V5a2 2 0 10-4 0v.341C7.67 6.165 6 8.388 6 11v3.159c0 .538-.214 1.055-.595 1.436L4 17h5m6 0v1a3 3 0 11-6 0v-1m6 0H9"/>
            </svg>
            <span>Notif</span>
            <span data-unread-badge class="absolute right-4 top-1.5 flex h-4 min-w-[1rem] items-center justify-center rounded-full bg-cyan-500 px-1 font-mono text-[10px] font-bold leading-none text-black {{ ($unreadNotifications ?? 0) > 0 ? '' : 'hidden' }}">{{ ($unreadNotifications ?? 0) > 99 ? '99+' : ($unreadNotifications ?? 0) }}</span>
        </a>

        <a href="{{ $profileUrl }}" class="flex flex-col items-center gap-0.5 py-2.5 text-[11px] font-medium {{ request()->routeIs('profile.*') ? 'text-cyan-400' : 'text-gray-500 hover:text-gray-300' }}">
            <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                <path stroke-linecap="round" stroke-linejoin="round" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/>
            </svg>
            <span>Profil</span>
        </a>
    </div>
</nav>
