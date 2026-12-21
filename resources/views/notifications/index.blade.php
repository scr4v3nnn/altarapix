<x-app-layout>
    <x-slot name="title">Notifikasi | AltaraPix</x-slot>

    <div class="mx-auto max-w-2xl px-4 py-8 sm:px-6 lg:px-8">
        <div class="flex flex-wrap items-center justify-between gap-3">
            <div>
                <h1 class="text-xl font-bold text-fg">Notifikasi</h1>
                <p class="mt-1 text-sm text-gray-500">Aktivitas yang berhubungan dengan kamu.</p>
            </div>
            @if ($notifications->total() > 0)
                <form method="POST" action="{{ route('notifications.read-all') }}">
                    @csrf
                    <button type="submit" class="btn-outline !py-1.5">Tandai semua dibaca</button>
                </form>
            @endif
        </div>

        @if ($notifications->isEmpty())
            <div class="card mt-6 flex flex-col items-center justify-center px-6 py-16 text-center">
                <span class="flex h-14 w-14 items-center justify-center rounded-sm bg-ink-800 text-gray-500">
                    <svg class="h-7 w-7" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M15 17h5l-1.405-1.405A2.032 2.032 0 0118 14.158V11a6.002 6.002 0 00-4-5.659V5a2 2 0 10-4 0v.341C7.67 6.165 6 8.388 6 11v3.159c0 .538-.214 1.055-.595 1.436L4 17h5m6 0v1a3 3 0 11-6 0v-1m6 0H9"/>
                    </svg>
                </span>
                <p class="mt-4 text-sm font-medium text-gray-200">Belum ada notifikasi</p>
                <p class="mt-1 max-w-sm text-xs text-gray-500">
                    Saat ada yang menyukai, mengomentari, atau mengikuti kamu, notifikasinya akan muncul di sini.
                </p>
            </div>
        @else
            <div class="mt-6 space-y-2">
                @foreach ($notifications as $n)
                    @php
                        $data = $n->data;
                        $actor = $actors[$data['actor_id'] ?? 0] ?? null;
                        $photo = $photos[$data['photo_id'] ?? 0] ?? null;
                        $isUnread = $n->read_at === null;
                        $kind = class_basename($n->type);
                    @endphp
                    @if ($kind === 'PhotoRemoved')
                        <a href="{{ route('notifications.open', $n->id) }}"
                           class="card flex items-center gap-3 p-3 transition-colors hover:border-cyan-500/60 {{ $isUnread ? 'border-cyan-500/60 bg-cyan-500/10' : '' }}">
                            <span class="flex h-10 w-10 shrink-0 items-center justify-center rounded-sm bg-red-500/15 text-red-400">
                                <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/></svg>
                            </span>
                            <div class="min-w-0 flex-1">
                                <p class="text-sm text-gray-200">
                                    <span class="font-semibold text-fg">Fotomu{{ ! empty($data['registration']) ? ' ('.$data['registration'].')' : '' }} dihapus moderator</span>
                                </p>
                                <p class="mt-0.5 text-xs text-gray-500">Alasan: {{ $data['reason'] ?? '—' }}</p>
                                <p class="mt-0.5 font-mono text-[11px] text-gray-600">{{ $n->created_at->diffForHumans() }}</p>
                            </div>
                            @if ($isUnread)
                                <span class="h-2.5 w-2.5 shrink-0 rounded-full bg-cyan-400" title="Belum dibaca"></span>
                            @endif
                        </a>
                    @elseif ($actor)
                        <a href="{{ route('notifications.open', $n->id) }}"
                           class="card flex items-center gap-3 p-3 transition-colors hover:border-cyan-500/60 {{ $isUnread ? 'border-cyan-500/60 bg-cyan-500/10' : '' }}">
                            <img src="{{ user_avatar_url($actor) }}" alt="{{ $actor->name }}" class="h-10 w-10 shrink-0 rounded-sm object-cover">
                            <div class="min-w-0 flex-1">
                                <p class="text-sm text-gray-200">
                                    <span class="font-semibold text-fg">{{ $actor->name }}</span>
                                    @if ($kind === 'PhotoLiked')
                                        menyukai fotomu
                                    @elseif ($kind === 'PhotoCommented')
                                        mengomentari fotomu
                                    @elseif ($kind === 'CommentReplied')
                                        membalas komentarmu
                                    @elseif ($kind === 'UserFollowed')
                                        mulai mengikuti kamu
                                    @else
                                        berinteraksi denganmu
                                    @endif
                                </p>
                                @if (! empty($data['excerpt']))
                                    <p class="mt-0.5 truncate text-xs text-gray-500">&ldquo;{{ $data['excerpt'] }}&rdquo;</p>
                                @endif
                                <p class="mt-0.5 font-mono text-[11px] text-gray-600">{{ $n->created_at->diffForHumans() }}</p>
                            </div>
                            @if ($photo)
                                <img src="{{ photo_url($photo->thumbnail_path) }}" alt="" class="h-12 w-12 shrink-0 rounded-sm object-cover">
                            @endif
                            @if ($isUnread)
                                <span class="h-2.5 w-2.5 shrink-0 rounded-full bg-cyan-400" title="Belum dibaca"></span>
                            @endif
                        </a>
                    @endif
                @endforeach
            </div>

            <div class="mt-6">
                {{ $notifications->links() }}
            </div>
        @endif
    </div>
</x-app-layout>
