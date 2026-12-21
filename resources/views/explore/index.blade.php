<x-app-layout>
    <x-slot name="title">Explore | AltaraPix</x-slot>

    <div class="mx-auto max-w-7xl px-4 py-6 sm:px-6 lg:px-8">
        {{-- Header + tabs --}}
        <div class="flex flex-wrap items-center justify-between gap-3">
            <div>
                <h1 class="text-xl font-bold text-fg">Explore</h1>
                <p class="mt-1 text-sm text-gray-500">Temukan foto virtual dan spotter baru.</p>
            </div>
            <div class="flex rounded-sm border border-gray-700 p-0.5">
                <a href="{{ route('explore') }}" class="rounded-sm px-3 py-1.5 text-xs font-semibold {{ $tab === 'photos' ? 'bg-cyan-500 text-black' : 'text-gray-300 hover:text-fg' }}">Foto</a>
                <a href="{{ route('explore', ['tab' => 'people']) }}" class="rounded-sm px-3 py-1.5 text-xs font-semibold {{ $tab === 'people' ? 'bg-cyan-500 text-black' : 'text-gray-300 hover:text-fg' }}">Spotter</a>
            </div>
        </div>

        @if ($tab === 'photos')
            {{-- Filters --}}
            <form method="GET" action="{{ route('explore') }}" class="card mt-4 p-4">
                <div class="grid gap-2 sm:grid-cols-2 lg:grid-cols-4">
                    <select name="airline" class="input py-2" aria-label="Maskapai">
                        <option value="">Semua Maskapai</option>
                        @foreach ($filters['airlines'] as $a)
                            <option value="{{ $a->id }}" @selected((int) request('airline') === $a->id)>{{ $a->name }}</option>
                        @endforeach
                    </select>
                    <select name="airport" class="input py-2" aria-label="Bandara">
                        <option value="">Semua Bandara</option>
                        @foreach ($filters['airports'] as $a)
                            <option value="{{ $a->id }}" @selected((int) request('airport') === $a->id)>{{ $a->name }}{{ $a->iata ? ' ('.$a->iata.')' : '' }}</option>
                        @endforeach
                    </select>
                    <select name="aircraft" class="input py-2" aria-label="Tipe Pesawat">
                        <option value="">Semua Tipe Pesawat</option>
                        @foreach ($filters['aircrafts'] as $a)
                            <option value="{{ $a->id }}" @selected((int) request('aircraft') === $a->id)>{{ $a->name }}</option>
                        @endforeach
                    </select>
                    <select name="sort" class="input py-2" aria-label="Urutkan">
                        <option value="latest" @selected($sort === 'latest')>Terbaru</option>
                        <option value="popular" @selected($sort === 'popular')>Populer</option>
                    </select>
                </div>
                <div class="mt-3 flex gap-2">
                    <button type="submit" class="btn-primary !px-4 !py-1.5">Terapkan</button>
                    <a href="{{ route('explore') }}" class="btn-outline !px-4 !py-1.5">Reset</a>
                </div>
            </form>

            <p class="mt-4 font-mono text-xs text-gray-500">{{ number_format($photos->total()) }} foto</p>

            <div class="mt-3 grid grid-cols-2 gap-3 sm:grid-cols-3 lg:grid-cols-4">
                @forelse ($photos as $p)
                    <x-photo-card :photo="$p" />
                @empty
                    <p class="col-span-full py-20 text-center text-gray-500">
                        Belum ada foto yang cocok dengan filter ini.
                        <a href="{{ route('explore') }}" class="text-cyan-400 hover:underline">Reset filter</a>
                    </p>
                @endforelse
            </div>
            <div class="mt-8">
                {{ $photos->links() }}
            </div>
        @else
            {{-- People search --}}
            <form method="GET" action="{{ route('explore') }}" class="card mt-4 p-4">
                <input type="hidden" name="tab" value="people">
                <div class="flex flex-col gap-2 sm:flex-row">
                    <div class="relative flex-1">
                        <svg class="pointer-events-none absolute left-3 top-1/2 h-4 w-4 -translate-y-1/2 text-gray-500" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M21 21l-4.35-4.35M17 11a6 6 0 11-12 0 6 6 0 0112 0z" />
                        </svg>
                        <input type="search" name="q" value="{{ $q }}" placeholder="Cari nama atau @username..." class="input py-2 pl-9">
                    </div>
                    <div class="flex gap-2">
                        <button type="submit" class="btn-primary">Cari</button>
                        @if ($q !== '')
                            <a href="{{ route('explore', ['tab' => 'people']) }}" class="btn-outline">Reset</a>
                        @endif
                    </div>
                </div>
            </form>

            <div class="mt-4 flex flex-wrap items-baseline gap-2">
                <h2 class="text-sm font-semibold uppercase tracking-wide text-gray-400">
                    {{ $q !== '' ? 'Hasil Pencarian' : 'Saran Untuk Diikuti' }}
                </h2>
                <span class="font-mono text-xs text-gray-500">{{ number_format($people->total()) }} spotter</span>
            </div>

            <div class="mt-3 grid gap-3 sm:grid-cols-2 lg:grid-cols-3">
                @forelse ($people as $u)
                    <x-user-card :user="$u" :is-following="in_array($u->id, $followingIds, true)" />
                @empty
                    <p class="col-span-full py-16 text-center text-gray-500">
                        @if ($q !== '')
                            Tidak ada spotter yang cocok dengan &ldquo;{{ $q }}&rdquo;.
                            <a href="{{ route('explore', ['tab' => 'people']) }}" class="text-cyan-400 hover:underline">Reset pencarian</a>
                        @elseif (auth()->check())
                            Kamu sudah mengikuti semua spotter di sini.
                        @else
                            Belum ada spotter.
                        @endif
                    </p>
                @endforelse
            </div>
            <div class="mt-8">
                {{ $people->links() }}
            </div>
        @endif
    </div>
</x-app-layout>
