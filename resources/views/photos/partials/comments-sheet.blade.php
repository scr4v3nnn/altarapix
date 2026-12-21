@php
    $topLevelComments = $photo->comments->whereNull('parent_id');
@endphp

@auth
    <form data-comment-form data-photo-id="{{ $photo->id }}" data-store-url="{{ route('photos.comments.store', $photo) }}" class="mb-4">
        <textarea name="body" rows="2" class="input" placeholder="Tulis komentar..." required maxlength="1000"></textarea>
        <button type="submit" class="btn-primary mt-2 !py-1.5">Kirim Komentar</button>
    </form>
@else
    <p class="mb-4 text-sm text-gray-500">
        <a href="{{ route('login') }}" class="text-cyan-400 hover:underline">Login</a> untuk berkomentar.
    </p>
@endauth

<div class="space-y-3">
    @forelse ($topLevelComments as $comment)
        <div class="rounded-sm border border-gray-800 p-3">
            <div class="flex items-center gap-2">
                <img src="{{ user_avatar_url($comment->user) }}" alt="{{ $comment->user->name }}" class="h-6 w-6 rounded-sm object-cover">
                @if ($comment->user->username)
                    <a href="{{ route('profile.show', $comment->user->username) }}" class="text-sm font-medium text-gray-200 hover:text-cyan-400">{{ $comment->user->name }}</a>
                @else
                    <span class="text-sm font-medium text-gray-200">{{ $comment->user->name }}</span>
                @endif
                <span class="font-mono text-xs text-gray-500">{{ $comment->created_at->diffForHumans() }}</span>
            </div>
            <p class="mt-2 text-sm text-gray-300">{{ $comment->body }}</p>

            @auth
                <details class="mt-2">
                    <summary class="cursor-pointer font-mono text-xs text-cyan-400 hover:underline">Balas</summary>
                    <form data-comment-form data-photo-id="{{ $photo->id }}" data-store-url="{{ route('photos.comments.store', $photo) }}" class="mt-2">
                        <input type="hidden" name="parent_id" value="{{ $comment->id }}">
                        <textarea name="body" rows="2" class="input" placeholder="Balas komentar ini..." required maxlength="1000"></textarea>
                        <button type="submit" class="btn-outline mt-2 !py-1.5">Kirim Balasan</button>
                    </form>
                </details>
            @endauth

            @foreach ($photo->comments->where('parent_id', $comment->id) as $reply)
                <div class="mt-3 border-l-2 border-gray-700 pl-3">
                    <div class="flex items-center gap-2">
                        <img src="{{ user_avatar_url($reply->user) }}" alt="{{ $reply->user->name }}" class="h-5 w-5 rounded-sm object-cover">
                        @if ($reply->user->username)
                            <a href="{{ route('profile.show', $reply->user->username) }}" class="text-xs font-medium text-gray-300 hover:text-cyan-400">{{ $reply->user->name }}</a>
                        @else
                            <span class="text-xs font-medium text-gray-300">{{ $reply->user->name }}</span>
                        @endif
                        <span class="font-mono text-[11px] text-gray-500">{{ $reply->created_at->diffForHumans() }}</span>
                    </div>
                    <p class="mt-1 text-sm text-gray-400">{{ $reply->body }}</p>
                </div>
            @endforeach
        </div>
    @empty
        <p class="py-6 text-center text-sm text-gray-500">Belum ada komentar. Jadilah yang pertama!</p>
    @endforelse
</div>
