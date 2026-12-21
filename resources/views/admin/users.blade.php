<x-app-layout>
    <x-slot name="title">User | Control Tower</x-slot>

    <div class="mx-auto max-w-4xl px-4 py-6 sm:px-6 lg:px-8">
        <div class="flex flex-wrap items-center justify-between gap-3">
            <div>
                <h1 class="text-xl font-bold text-fg">User</h1>
                <p class="mt-1 text-sm text-gray-500">Semua akun &mdash; atur role admin.</p>
            </div>
            <div class="flex flex-wrap gap-2">
                <a href="{{ route('admin.comments') }}" class="btn-outline !py-1.5">Komentar</a>
                <a href="{{ route('admin.insights') }}" class="btn-outline !py-1.5">Insights</a>
                <a href="{{ route('admin.index') }}" class="btn-outline !py-1.5">&larr; Moderasi</a>
            </div>
        </div>

        <div class="mt-5 space-y-2">
            @forelse ($users as $u)
                <div class="card flex flex-wrap items-center gap-3 p-3">
                    @if ($u->username)
                        <a href="{{ route('profile.show', $u->username) }}" class="shrink-0">
                            <img src="{{ user_avatar_url($u) }}" alt="" class="h-10 w-10 rounded-sm object-cover">
                        </a>
                    @else
                        <img src="{{ user_avatar_url($u) }}" alt="" class="h-10 w-10 shrink-0 rounded-sm object-cover">
                    @endif

                    <div class="min-w-0 flex-1">
                        <p class="truncate text-sm font-semibold text-fg">
                            {{ $u->name }}
                            @if ($u->isAdmin())
                                <span class="badge-amber ml-1">ADMIN</span>
                            @endif
                        </p>
                        <p class="truncate font-mono text-xs text-gray-500">
                            @if ($u->username)
                                <span class="text-cyan-400">&#64;{{ $u->username }}</span> &middot;
                            @endif
                            {{ $u->email }}
                        </p>
                        <p class="mt-0.5 font-mono text-[11px] text-gray-500">
                            {{ number_format($u->photos_count) }} foto &middot; {{ number_format($u->followers_count) }} follower &middot; gabung {{ $u->created_at?->format('d M Y') }}
                        </p>
                    </div>

                    @if ($u->id !== auth()->id())
                        <x-confirm-modal
                            :action="route('admin.users.toggle-admin', $u)"
                            method="PATCH"
                            :title="$u->isAdmin() ? 'Cabut admin dari '.$u->name.'?' : 'Jadikan '.$u->name.' admin?'"
                            :confirm="$u->isAdmin() ? 'Cabut admin' : 'Jadikan admin'"
                            :danger="$u->isAdmin()">
                            <x-slot name="trigger">
                                <button type="button" class="{{ $u->isAdmin() ? 'btn-outline' : 'btn-primary' }} !px-2.5 !py-1 text-xs">{{ $u->isAdmin() ? 'Cabut Admin' : 'Jadikan Admin' }}</button>
                            </x-slot>
                            @if ($u->isAdmin())
                                <p>{{ $u->name }} bakal kehilangan akses ke Control Tower.</p>
                            @else
                                <p>{{ $u->name }} bakal dapat akses penuh ke Control Tower (moderasi, komentar, user, insights).</p>
                            @endif
                        </x-confirm-modal>
                    @else
                        <span class="font-mono text-[11px] text-gray-600">akun kamu</span>
                    @endif
                </div>
            @empty
                <p class="card p-10 text-center text-sm text-gray-500">Belum ada user.</p>
            @endforelse
        </div>

        <div class="mt-6">
            {{ $users->links() }}
        </div>
    </div>
</x-app-layout>
