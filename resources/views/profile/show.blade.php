@php
    $avatarUrl = user_avatar_url($user);
    $ogTitle = $user->name . ' (@' . $user->username . ') | AltaraPix';
    $ogDesc = $user->bio ?: 'Profil fotografer virtual di AltaraPix — Pixels in the Clouds.';
    $ogImage = url($avatarUrl);
@endphp

<x-app-layout>
    <x-slot name="title">{{ $ogTitle }}</x-slot>
    <x-slot name="description">{{ \Illuminate\Support\Str::limit($ogDesc, 160) }}</x-slot>
    <x-slot name="meta">
        <meta property="og:title" content="{{ $ogTitle }}">
        <meta property="og:description" content="{{ \Illuminate\Support\Str::limit($ogDesc, 160) }}">
        <meta property="og:image" content="{{ $ogImage }}">
        <meta property="og:type" content="profile">
        <meta property="og:url" content="{{ url()->current() }}">
        <meta name="twitter:card" content="summary">
        <meta name="twitter:title" content="{{ $ogTitle }}">
        <meta name="twitter:image" content="{{ $ogImage }}">
    </x-slot>

    <div class="mx-auto max-w-5xl px-4 py-6 sm:px-6 lg:px-8">
        {{-- Cover --}}
        <div class="card overflow-hidden">
            @if ($user->cover_path)
                <img src="{{ photo_url($user->cover_path) }}" alt="Cover {{ $user->name }}" class="h-36 w-full object-cover sm:h-52">
            @else
                <div class="h-36 w-full bg-gradient-to-r from-ink-800 via-ink-750 to-cyan-950/60 sm:h-52"></div>
            @endif
        </div>

        {{-- Identity --}}
        <div class="-mt-10 px-4 sm:px-6">
            <div class="flex flex-wrap items-end justify-between gap-4">
                <div class="flex items-end gap-4">
                    <img src="{{ $avatarUrl }}" alt="Avatar {{ $user->name }}" class="h-20 w-20 rounded-sm border-2 border-ink-900 bg-ink-800 object-cover sm:h-24 sm:w-24">
                    <div class="pb-1">
                        <h1 class="text-xl font-bold text-fg">{{ $user->name }}</h1>
                        <p class="font-mono text-sm text-cyan-400">&#64;{{ $user->username }}</p>
                    </div>
                </div>
                <div class="pb-1">
                    @auth
                        @if (Auth::id() === $user->id)
                            <a href="{{ route('profile.edit') }}" class="btn-outline">Edit Profil</a>
                        @else
                            <form method="POST" action="{{ route('follow.toggle', $user->username) }}">
                                @csrf
                                <button type="submit" class="{{ $isFollowing ? 'btn-outline' : 'btn-primary' }}">
                                    {{ $isFollowing ? 'Following' : 'Follow' }}
                                </button>
                            </form>
                        @endif
                    @else
                        <a href="{{ route('login') }}" class="btn-primary">Login untuk Follow</a>
                    @endauth
                </div>
            </div>

            @if ($user->bio)
                <p class="mt-4 max-w-2xl text-sm leading-relaxed text-gray-300">{{ $user->bio }}</p>
            @endif

            {{-- Stats --}}
            <div class="mt-5 grid grid-cols-3 gap-3 sm:grid-cols-5">
                <div class="card p-3 text-center">
                    <p class="font-mono text-lg font-bold text-fg">{{ number_format($stats['photos']) }}</p>
                    <p class="mt-0.5 text-[11px] text-gray-500">Postingan</p>
                </div>
                <div class="card p-3 text-center">
                    <p class="font-mono text-lg font-bold text-cyan-300">{{ number_format($stats['followers']) }}</p>
                    <p class="mt-0.5 text-[11px] text-gray-500">Followers</p>
                </div>
                <div class="card p-3 text-center">
                    <p class="font-mono text-lg font-bold text-cyan-300">{{ number_format($stats['following']) }}</p>
                    <p class="mt-0.5 text-[11px] text-gray-500">Following</p>
                </div>
                <div class="card p-3 text-center">
                    <p class="font-mono text-lg font-bold text-red-400">{{ number_format($stats['likes']) }}</p>
                    <p class="mt-0.5 text-[11px] text-gray-500">Likes Diterima</p>
                </div>
                <div class="card p-3 text-center">
                    <p class="font-mono text-lg font-bold text-amber-300">{{ number_format($stats['views']) }}</p>
                    <p class="mt-0.5 text-[11px] text-gray-500">Total Views</p>
                </div>
            </div>
        </div>

        {{-- Tabs (owner only) --}}
        @if ($isOwner)
            <div class="mt-8 flex gap-1 border-b border-gray-800">
                <a href="{{ route('profile.show', $user->username) }}"
                   class="-mb-px border-b-2 px-3 py-2 text-sm font-medium {{ $tab === 'posts' ? 'border-cyan-400 text-fg' : 'border-transparent text-gray-500 hover:text-gray-300' }}">Postingan</a>
                <a href="{{ route('profile.show', ['username' => $user->username, 'tab' => 'saved']) }}"
                   class="-mb-px border-b-2 px-3 py-2 text-sm font-medium {{ $tab === 'saved' ? 'border-cyan-400 text-fg' : 'border-transparent text-gray-500 hover:text-gray-300' }}">Disimpan ({{ $stats['saved'] }})</a>
            </div>
        @endif

        {{-- Posts / Saved grid --}}
        <section class="mt-6">
            <h2 class="mb-3 text-sm font-semibold uppercase tracking-wide text-gray-400">{{ $tab === 'saved' ? 'Disimpan' : 'Postingan' }}</h2>
            <div class="grid grid-cols-2 gap-3 sm:grid-cols-3 lg:grid-cols-4">
                @forelse ($photos as $p)
                    <x-photo-card :photo="$p" />
                @empty
                    <p class="col-span-full py-16 text-center text-gray-500">
                        {{ $tab === 'saved' ? 'Belum ada foto yang disimpan.' : 'Belum ada foto yang diunggah.' }}
                    </p>
                @endforelse
            </div>
            <div class="mt-8">
                {{ $photos->links() }}
            </div>
        </section>
    </div>
</x-app-layout>
