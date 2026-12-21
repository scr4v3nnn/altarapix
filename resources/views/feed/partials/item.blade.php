@php
    $feedUrl = photo_url($photo->feed_path ?: $photo->image_path);
    $detailUrl = route('photos.show', $photo);
@endphp

<section class="feed-item relative h-[100dvh] w-full snap-start snap-always overflow-hidden bg-black" data-photo-id="{{ $photo->id }}">
    {{-- Blurred backdrop fills the letterbox area for landscape shots --}}
    <img src="{{ $feedUrl }}" alt="" aria-hidden="true" class="pointer-events-none absolute inset-0 h-full w-full scale-110 object-cover opacity-45 blur-2xl">

    {{-- Main image, full frame contained --}}
    <div class="absolute inset-0 flex items-center justify-center">
        <img src="{{ $feedUrl }}" alt="{{ $photo->registration ?? 'Aircraft photo' }}" loading="lazy" decoding="async"
             class="max-h-full max-w-full object-contain">
    </div>

    {{-- Bottom gradient for legibility --}}
    <div class="pointer-events-none absolute inset-x-0 bottom-0 h-72 bg-gradient-to-t from-black/90 via-black/50 to-transparent"></div>

    {{-- Info + action bar --}}
    <div class="absolute inset-x-4 bottom-5 z-20 flex items-end justify-between gap-3 sm:inset-x-6 sm:bottom-7">
        <div class="min-w-0 flex-1 pb-1">
            <a href="{{ route('profile.show', $photo->user->username) }}" class="font-mono text-sm font-semibold text-white hover:text-[#67e8f9]">&#64;{{ $photo->user->username }}</a>
            <p class="mt-1 font-mono text-xl font-bold leading-none text-[#67e8f9]">{{ $photo->registration ?? '—' }}</p>
            <p class="mt-1.5 text-sm text-[#e5e7eb]">
                {{ $photo->airline?->name ?? '—' }}
                @if ($photo->aircraft) &middot; {{ $photo->aircraft->name }} @endif
                @if ($photo->airport) &middot; {{ $photo->airport->iata ?? $photo->airport->name }} @endif
            </p>
            @if ($photo->description)
                <p class="mt-1 line-clamp-2 max-w-xl text-sm text-[#d1d5db]">{{ $photo->description }}</p>
            @endif
            <a href="{{ $detailUrl }}" class="mt-2 inline-flex items-center gap-1 text-xs font-medium text-[#d1d5db] hover:text-[#67e8f9]">
                Lihat detail
                <svg class="h-3.5 w-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M9 5l7 7-7 7"/></svg>
            </a>
        </div>

        <div class="flex shrink-0 flex-col items-center gap-4">
            <a href="{{ route('profile.show', $photo->user->username) }}" class="h-11 w-11 overflow-hidden rounded-sm border-2 border-white/80 shadow-lg">
                <img src="{{ user_avatar_url($photo->user) }}" alt="{{ $photo->user->name }}" class="h-full w-full object-cover">
            </a>

            {{-- Like --}}
            <button type="button" data-action="like" data-url="{{ route('photos.like', $photo) }}" data-liked="{{ $liked ? '1' : '0' }}"
                    class="flex flex-col items-center gap-1 text-white" aria-label="Like">
                <span class="flex h-10 w-10 items-center justify-center rounded-full bg-black/40 backdrop-blur">
                    <svg class="js-like-icon h-6 w-6 {{ $liked ? 'text-red-500' : '' }}" viewBox="0 0 24 24" fill="{{ $liked ? 'currentColor' : 'none' }}" stroke="currentColor" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M21 8.25c0-2.485-2.099-4.5-4.688-4.5-1.935 0-3.597 1.126-4.312 2.733-.715-1.607-2.377-2.733-4.313-2.733C5.1 3.75 3 5.765 3 8.25c0 7.22 9 12 9 12s9-4.78 9-12z"/>
                    </svg>
                </span>
                <span class="js-like-count font-mono text-xs">{{ $photo->likes_count }}</span>
            </button>

            {{-- Comment --}}
            <button type="button" data-action="comment" data-comments-url="{{ route('photos.comments.index', $photo) }}"
                    class="flex flex-col items-center gap-1 text-white" aria-label="Komentar">
                <span class="flex h-10 w-10 items-center justify-center rounded-full bg-black/40 backdrop-blur">
                    <svg class="h-6 w-6" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M8 12h.01M12 12h.01M16 12h.01M21 12c0 4.418-4.03 8-9 8a9.863 9.863 0 01-4.255-.949L3 20l1.395-3.72C3.512 15.042 3 13.574 3 12c0-4.418 4.03-8 9-8s9 3.582 9 8z"/>
                    </svg>
                </span>
                <span class="js-comment-count font-mono text-xs">{{ $photo->comments_count }}</span>
            </button>

            {{-- Share --}}
            <button type="button" data-action="share" data-url="{{ $detailUrl }}" data-title="{{ $photo->registration ?? 'Aircraft' }} — AltaraPix"
                    class="flex flex-col items-center gap-1 text-white" aria-label="Bagikan">
                <span class="flex h-10 w-10 items-center justify-center rounded-full bg-black/40 backdrop-blur">
                    <svg class="h-6 w-6" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M8.684 13.342a3 3 0 100 1.316m0-1.316l6.632-3.316m0 0a3 3 0 105.264-1.316 3 3 0 00-5.264 1.316zm0 0v1.316m-6.632 3.316l6.632 3.316"/>
                    </svg>
                </span>
                <span class="font-mono text-xs">Share</span>
            </button>

            {{-- Save --}}
            <button type="button" data-action="save" data-url="{{ route('photos.save', $photo) }}" data-saved="{{ $saved ? '1' : '0' }}"
                    class="flex flex-col items-center gap-1 text-white" aria-label="Simpan">
                <span class="flex h-10 w-10 items-center justify-center rounded-full bg-black/40 backdrop-blur">
                    <svg class="js-save-icon h-6 w-6 {{ $saved ? 'text-[#22d3ee]' : '' }}" viewBox="0 0 24 24" fill="{{ $saved ? 'currentColor' : 'none' }}" stroke="currentColor" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M5 5a2 2 0 012-2h10a2 2 0 012 2v16l-7-3.5L5 21V5z"/>
                    </svg>
                </span>
                <span class="js-save-label font-mono text-xs">{{ $saved ? 'Disimpan' : 'Simpan' }}</span>
            </button>
        </div>
    </div>
</section>
