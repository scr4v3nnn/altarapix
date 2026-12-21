<x-app-layout>
    <x-slot name="title">Komentar | Control Tower</x-slot>

    <div class="mx-auto max-w-4xl px-4 py-6 sm:px-6 lg:px-8">
        <div class="flex flex-wrap items-center justify-between gap-3">
            <div>
                <h1 class="text-xl font-bold text-fg">Komentar</h1>
                <p class="mt-1 text-sm text-gray-500">Komentar terbaru &mdash; hapus yang melanggar.</p>
            </div>
            <div class="flex flex-wrap gap-2">
                <a href="{{ route('admin.users') }}" class="btn-outline !py-1.5">User</a>
                <a href="{{ route('admin.insights') }}" class="btn-outline !py-1.5">Insights</a>
                <a href="{{ route('admin.index') }}" class="btn-outline !py-1.5">&larr; Moderasi</a>
            </div>
        </div>

        <div class="mt-5 space-y-2">
            @forelse ($comments as $c)
                <div class="card p-3">
                    <div class="flex items-start gap-3">
                        @if ($c->user)
                            <img src="{{ user_avatar_url($c->user) }}" alt="" class="h-9 w-9 shrink-0 rounded-sm object-cover">
                        @endif
                        <div class="min-w-0 flex-1">
                            <p class="text-sm">
                                @if ($c->user)
                                    <a href="{{ route('profile.show', $c->user->username) }}" class="font-semibold text-fg hover:text-cyan-400">{{ $c->user->name }}</a>
                                    <span class="font-mono text-xs text-cyan-400">&#64;{{ $c->user->username }}</span>
                                @else
                                    <span class="font-semibold text-gray-500">Akun dihapus</span>
                                @endif
                                <span class="font-mono text-[11px] text-gray-600">&middot; {{ $c->created_at->diffForHumans() }}</span>
                                @if ($c->parent_id)
                                    <span class="ml-1 rounded-sm bg-ink-800 px-1.5 py-0.5 font-mono text-[10px] text-gray-400">balasan</span>
                                @endif
                            </p>
                            <p class="mt-1 break-words text-sm text-gray-300">{{ $c->body }}</p>
                            @if ($c->photo)
                                <a href="{{ route('photos.show', $c->photo) }}" class="mt-2 inline-flex items-center gap-2 text-xs text-gray-500 hover:text-cyan-400">
                                    <img src="{{ photo_url($c->photo->thumbnail_path) }}" alt="" class="h-8 w-10 rounded-sm border border-gray-700 object-cover">
                                    <span class="font-mono">{{ $c->photo->registration ?? 'Foto #'.$c->photo->id }}</span>
                                </a>
                            @else
                                <p class="mt-2 text-xs text-gray-600">Foto sudah dihapus.</p>
                            @endif
                        </div>

                        <x-confirm-modal :action="route('admin.comments.destroy', $c)" method="DELETE" title="Hapus komentar?" confirm="Hapus">
                            <x-slot name="trigger">
                                <button type="button" class="btn-danger !px-2.5 !py-1 text-xs">Hapus</button>
                            </x-slot>
                            <p class="break-words">&ldquo;{{ \Illuminate\Support\Str::limit($c->body, 140) }}&rdquo;</p>
                            <p class="mt-1 text-xs text-gray-500">Balasan dari komentar ini ikut terhapus.</p>
                        </x-confirm-modal>
                    </div>
                </div>
            @empty
                <p class="card p-10 text-center text-sm text-gray-500">Belum ada komentar.</p>
            @endforelse
        </div>

        <div class="mt-6">
            {{ $comments->links() }}
        </div>
    </div>
</x-app-layout>
