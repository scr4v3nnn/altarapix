@props(['user', 'isFollowing' => false])

@php
    $isMe = auth()->id() === $user->id;
@endphp

<div class="card flex items-center gap-3 p-3">
    <a href="{{ route('profile.show', $user->username) }}" class="shrink-0">
        <img src="{{ user_avatar_url($user) }}" alt="{{ $user->name }}" class="h-11 w-11 rounded-sm object-cover">
    </a>
    <div class="min-w-0 flex-1">
        <a href="{{ route('profile.show', $user->username) }}" class="block truncate text-sm font-semibold text-fg hover:text-cyan-400">{{ $user->name }}</a>
        <p class="truncate font-mono text-xs text-cyan-400">&#64;{{ $user->username }}</p>
        @if ($user->bio)
            <p class="mt-0.5 line-clamp-2 text-xs text-gray-400">{{ $user->bio }}</p>
        @endif
        <p class="mt-0.5 truncate font-mono text-[11px] text-gray-500">{{ number_format($user->followers_count) }} follower{{ $user->followers_count == 1 ? '' : 's' }} &middot; {{ number_format($user->photos_count) }} foto</p>
    </div>
    @if (! $isMe)
        <div class="shrink-0">
            @auth
                <form method="POST" action="{{ route('follow.toggle', $user->username) }}">
                    @csrf
                    <button type="submit" class="{{ $isFollowing ? 'btn-outline' : 'btn-primary' }} !px-3 !py-1.5 text-xs">{{ $isFollowing ? 'Following' : 'Follow' }}</button>
                </form>
            @else
                <a href="{{ route('login') }}" class="btn-primary !px-3 !py-1.5 text-xs">Follow</a>
            @endauth
        </div>
    @endif
</div>
