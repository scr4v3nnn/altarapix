@php
    $feedUrl = photo_url($photo->feed_path ?: $photo->image_path);
    $detailUrl = route('photos.show', $photo);
@endphp

<section class="feed-item relative h-[100dvh] w-full snap-start snap-always overflow-hidden bg-ink-950" data-photo-id="{{ $photo->id }}">
    {{-- Blurred backdrop (paper-washed) --}}
    <img src="{{ $feedUrl }}" alt="" aria-hidden="true" class="pointer-events-none absolute inset-0 h-full w-full scale-110 object-cover opacity-40 blur-2xl">
    <div class="pointer-events-none absolute inset-0 bg-ink-950/35"></div>

    <div class="relative z-10 mx-auto flex h-full max-w-3xl flex-col justify-center gap-3 px-4 pb-[calc(1rem+env(safe-area-inset-bottom))] pt-16 sm:px-8">
        {{-- Polaroid --}}
        <div class="flex justify-center">
            <figure class="card max-w-full rotate-[-0.7deg] p-2.5 pb-2 sm:p-3 sm:pb-2">
                <img src="{{ $feedUrl }}" alt="{{ $photo->registration ?? 'Aircraft photo' }}" loading="lazy" decoding="async"
                     class="sketch-frame max-h-[46dvh] w-auto max-w-full object-contain sm:max-h-[52dvh]">
                <figcaption class="mt-2 flex items-center justify-between gap-3 px-1">
                    <span class="font-display text-2xl font-bold leading-none text-fg">{{ $photo->registration ?? '—' }}</span>
                    <span class="font-mono text-[10px] text-gray-500">
                        @if ($photo->airport) {{ $photo->airport->iata ?? $photo->airport->name }} @endif
                    </span>
                </figcaption>
            </figure>
        </div>

        {{-- Info card --}}
        <div class="card relative mx-auto w-full max-w-xl rotate-[0.4deg] p-3">
            <a href="{{ route('profile.show', $photo->user->username) }}" class="inline-flex items-center gap-2">
                <img src="{{ user_avatar_url($photo->user) }}" alt="{{ $photo->user->name }}" class="sketch-frame h-7 w-7 object-cover">
                <span class="font-mono text-xs font-semibold text-cyan-400 hover:underline">&#64;{{ $photo->user->username }}</span>
            </a>
            <p class="mt-1 text-xl leading-snug text-fg">
                {{ $photo->airline?->name ?? '—' }}
                @if ($photo->aircraft)
                    <span class="text-gray-400">&middot; {{ $photo->aircraft->name }}</span>
                @endif
            </p>
            <p class="font-mono text-[11px] text-gray-500">
                @if ($photo->airport) {{ $photo->airport->iata ?? $photo->airport->name }} &middot; @endif
                {{ $photo->airline?->icao ?? '' }}
            </p>
            @if ($photo->description)
                <p class="mt-1 line-clamp-2 text-sm text-gray-300">{{ $photo->description }}</p>
            @endif
            <a href="{{ $detailUrl }}" class="mt-1.5 inline-flex items-center gap-1 font-mono text-xs text-cyan-400 hover:underline">
                Lihat detail
                <svg class="h-3.5 w-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M9 5l7 7-7 7"/></svg>
            </a>
        </div>

        {{-- Action bar --}}
        <div class="flex items-start justify-center gap-5 sm:gap-8">
            {{-- Like --}}
            <button type="button" data-action="like" data-url="{{ route('photos.like', $photo) }}" data-liked="{{ $liked ? '1' : '0' }}"
                    class="flex flex-col items-center gap-0.5" aria-label="Like">
                <span class="sketch-btn">
                    <svg class="js-like-icon h-6 w-6 {{ $liked ? 'text-red-500' : '' }}" viewBox="0 0 24 24" fill="{{ $liked ? 'currentColor' : 'none' }}" stroke="currentColor" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M21 8.25c0-2.485-2.099-4.5-4.688-4.5-1.935 0-3.597 1.126-4.312 2.733-.715-1.607-2.377-2.733-4.313-2.733C5.1 3.75 3 5.765 3 8.25c0 7.22 9 12 9 12s9-4.78 9-12z"/>
                    </svg>
                </span>
                <span class="js-like-count font-mono text-xs text-gray-300">{{ $photo->likes_count }}</span>
            </button>

            {{-- Comment --}}
            <button type="button" data-action="comment" data-comments-url="{{ route('photos.comments.index', $photo) }}"
                    class="flex flex-col items-center gap-0.5" aria-label="Komentar">
                <span class="sketch-btn">
                    <svg class="h-6 w-6" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M8 12h.01M12 12h.01M16 12h.01M21 12c0 4.418-4.03 8-9 8a9.863 9.863 0 01-4.255-.949L3 20l1.395-3.72C3.512 15.042 3 13.574 3 12c0-4.418 4.03-8 9-8s9 3.582 9 8z"/>
                    </svg>
                </span>
                <span class="js-comment-count font-mono text-xs text-gray-300">{{ $photo->comments_count }}</span>
            </button>

            {{-- Share --}}
            <button type="button" data-action="share" data-url="{{ $detailUrl }}" data-title="{{ $photo->registration ?? 'Aircraft' }} — AltaraPix"
                    class="flex flex-col items-center gap-0.5" aria-label="Bagikan">
                <span class="sketch-btn">
                    <svg class="h-6 w-6" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M8.684 13.342a3 3 0 100 1.316m0-1.316l6.632-3.316m0 0a3 3 0 105.264-1.316 3 3 0 00-5.264 1.316zm0 0v1.316m-6.632 3.316l6.632 3.316"/>
                    </svg>
                </span>
                <span class="font-mono text-[10px] text-gray-300">Share</span>
            </button>

            {{-- Save --}}
            <button type="button" data-action="save" data-url="{{ route('photos.save', $photo) }}" data-saved="{{ $saved ? '1' : '0' }}"
                    class="flex flex-col items-center gap-0.5" aria-label="Simpan">
                <span class="sketch-btn">
                    <svg class="js-save-icon h-6 w-6 {{ $saved ? 'text-amber-500' : '' }}" viewBox="0 0 24 24" fill="{{ $saved ? 'currentColor' : 'none' }}" stroke="currentColor" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M5 5a2 2 0 012-2h10a2 2 0 012 2v16l-7-3.5L5 21V5z"/>
                    </svg>
                </span>
                <span class="js-save-label font-mono text-[10px] text-gray-300">{{ $saved ? 'Disimpan' : 'Simpan' }}</span>
            </button>
        </div>
    </div>
</section>
