<x-app-layout>
    <x-slot name="title">Profil Saya | AltaraPix</x-slot>

    <div class="mx-auto max-w-4xl px-4 py-6 sm:px-6 lg:px-8">
        <div class="flex flex-wrap items-center justify-between gap-3">
            <div>
                <h1 class="text-xl font-bold text-fg">Profil Saya</h1>
                <p class="mt-1 text-sm text-gray-500">Statistik dan pengaturan akun.</p>
            </div>
            @if ($user->username)
                <a href="{{ route('profile.show', $user->username) }}" class="btn-outline">Lihat Profil Publik &rarr;</a>
            @endif
        </div>

        {{-- Stats --}}
        <div class="mt-6 grid grid-cols-2 gap-4 sm:grid-cols-4">
            <div class="card p-4 text-center">
                <p class="font-mono text-2xl font-bold text-cyan-300">{{ $user->photos_count }}</p>
                <p class="mt-1 text-xs text-gray-500">Foto Diunggah</p>
            </div>
            <div class="card p-4 text-center">
                <p class="font-mono text-2xl font-bold text-red-400">{{ $totalLikesReceived }}</p>
                <p class="mt-1 text-xs text-gray-500">Likes Diterima</p>
            </div>
            <div class="card p-4 text-center">
                <p class="font-mono text-2xl font-bold text-cyan-300">{{ $user->comments_count }}</p>
                <p class="mt-1 text-xs text-gray-500">Komentar Ditulis</p>
            </div>
            <div class="card p-4 text-center">
                <p class="font-mono text-2xl font-bold text-amber-300">{{ number_format($totalViews) }}</p>
                <p class="mt-1 text-xs text-gray-500">Total Views</p>
            </div>
        </div>

        {{-- Edit profile + avatar --}}
        <div class="card mt-6 p-6">
            <h2 class="text-sm font-semibold uppercase tracking-wide text-gray-400">Profil &amp; Avatar</h2>

            <form method="POST" action="{{ route('profile.update') }}" enctype="multipart/form-data" class="mt-4 space-y-5">
                @csrf
                @method('PATCH')

                <div class="flex items-center gap-4">
                    <img src="{{ user_avatar_url($user) }}" alt="Avatar" class="h-16 w-16 rounded-sm border border-gray-700 object-cover">
                    <div>
                        <p class="text-sm font-medium text-gray-200">{{ $user->name }}</p>
                        <p class="font-mono text-xs text-cyan-400">&#64;{{ $user->username }}</p>
                        <p class="font-mono text-xs text-gray-500">{{ $user->email }}</p>
                        <p class="text-xs text-gray-500">
                            {{ $user->isAdmin() ? 'Role: Admin' : 'Role: User' }}
                        </p>
                    </div>
                </div>

                <div class="grid gap-4 sm:grid-cols-2">
                    <div>
                        <label class="label" for="name">Nama</label>
                        <input id="name" type="text" name="name" value="{{ old('name', $user->name) }}" class="input mt-1" required autocomplete="name">
                        @error('name')<p class="mt-1 text-xs text-red-400">{{ $message }}</p>@enderror
                    </div>
                    <div>
                        <label class="label" for="username">Username</label>
                        <input id="username" type="text" name="username" value="{{ old('username', $user->username) }}" class="input mt-1 font-mono" required maxlength="20" autocomplete="username">
                        <p class="mt-1 text-xs text-gray-500">3–20 karakter (huruf, angka, underscore, dash). URL: /u/{{ old('username', $user->username) }}</p>
                        @error('username')<p class="mt-1 text-xs text-red-400">{{ $message }}</p>@enderror
                    </div>
                </div>

                <div>
                    <label class="label" for="email">Email</label>
                    <input id="email" type="email" name="email" value="{{ old('email', $user->email) }}" class="input mt-1" required autocomplete="email">
                    @error('email')<p class="mt-1 text-xs text-red-400">{{ $message }}</p>@enderror
                </div>

                <div>
                    <label class="label" for="bio">Bio</label>
                    <textarea id="bio" name="bio" rows="2" maxlength="300" class="input mt-1" placeholder="Ceritakan singkat tentang kamu...">{{ old('bio', $user->bio) }}</textarea>
                    @error('bio')<p class="mt-1 text-xs text-red-400">{{ $message }}</p>@enderror
                </div>

                {{-- Avatar upload (file) dengan preview --}}
                <div x-data="{
                        preview: '{{ user_avatar_url($user) }}',
                        onChange(e) {
                            const file = e.target.files[0];
                            if (file) preview = URL.createObjectURL(file);
                        }
                    }">
                    <label class="label" for="avatar">Foto Profil</label>
                    <div class="mt-1 flex items-center gap-3">
                        <img :src="preview" alt="Preview avatar" class="h-12 w-12 rounded-sm border border-gray-700 object-cover">
                        <input id="avatar" type="file" name="avatar" accept=".jpg,.jpeg,.png,.webp"
                               @change="onChange($event)"
                               class="input file:mr-3 file:rounded-sm file:border-0 file:bg-ink-750 file:px-3 file:py-1.5 file:text-sm file:text-gray-200">
                    </div>
                    <p class="mt-1 text-xs text-gray-500">Opsional — .jpg / .jpeg / .png / .webp, maks 2MB. Gambar akan di-crop persegi 512×512.</p>
                    @error('avatar')<p class="mt-1 text-xs text-red-400">{{ $message }}</p>@enderror
                </div>

                <div>
                    <label class="label" for="cover">Cover Profil</label>
                    @if ($user->cover_path)
                        <img src="{{ photo_url($user->cover_path) }}" alt="Cover" class="mb-2 h-24 w-full max-w-md rounded-sm border border-gray-700 object-cover">
                    @endif
                    <input id="cover" type="file" name="cover" accept=".jpg,.jpeg,.png,.webp"
                           class="input file:mr-3 file:rounded-sm file:border-0 file:bg-ink-750 file:px-3 file:py-1.5 file:text-sm file:text-gray-200">
                    <p class="mt-1 text-xs text-gray-500">Opsional — .jpg / .jpeg / .png / .webp, maks 2MB.</p>
                    @error('cover')<p class="mt-1 text-xs text-red-400">{{ $message }}</p>@enderror
                </div>

                <div class="flex items-center gap-3">
                    <button type="submit" class="btn-primary">Simpan Perubahan</button>
                    @if (session('status') === 'profile-updated')
                        <span x-data="{ show: true }" x-init="setTimeout(() => show = false, 2500)" x-show="show" class="font-mono text-sm text-green-400">Tersimpan.</span>
                    @endif
                </div>
            </form>
        </div>

        {{-- Password --}}
        <div class="card mt-6 p-6">
            <h2 class="text-sm font-semibold uppercase tracking-wide text-gray-400">Ubah Password</h2>

            <form method="POST" action="{{ route('password.update') }}" class="mt-4 space-y-5">
                @csrf
                @method('PUT')

                <div>
                    <label class="label" for="current_password">Password Saat Ini</label>
                    <input id="current_password" type="password" name="current_password" class="input mt-1" autocomplete="current-password" required>
                    @error('current_password')<p class="mt-1 text-xs text-red-400">{{ $message }}</p>@enderror
                </div>
                <div class="grid gap-4 sm:grid-cols-2">
                    <div>
                        <label class="label" for="password">Password Baru</label>
                        <input id="password" type="password" name="password" class="input mt-1" autocomplete="new-password" required>
                        @error('password')<p class="mt-1 text-xs text-red-400">{{ $message }}</p>@enderror
                    </div>
                    <div>
                        <label class="label" for="password_confirmation">Konfirmasi Password Baru</label>
                        <input id="password_confirmation" type="password" name="password_confirmation" class="input mt-1" autocomplete="new-password" required>
                    </div>
                </div>

                <button type="submit" class="btn-primary">Update Password</button>
            </form>
        </div>
    </div>
</x-app-layout>