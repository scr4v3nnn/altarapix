<x-app-layout>
    <x-slot name="title">Control Tower | AltaraPix</x-slot>

    <div class="mx-auto max-w-7xl px-4 py-6 sm:px-6 lg:px-8">
        <div class="flex flex-wrap items-center justify-between gap-3">
            <div>
                <h1 class="text-xl font-bold text-fg">Control Tower</h1>
                <p class="mt-1 text-sm text-gray-500">Panel moderasi — semua foto termasuk yang hidden.</p>
            </div>
            <div class="flex flex-wrap gap-2">
                <a href="{{ route('admin.users') }}" class="btn-outline !py-1.5">User</a>
                <a href="{{ route('admin.comments') }}" class="btn-outline !py-1.5">Komentar</a>
                <a href="{{ route('admin.insights') }}" class="btn-outline !py-1.5">Insights &rarr;</a>
            </div>
        </div>

        {{-- Ringkasan --}}
        <div class="mt-5 grid grid-cols-2 gap-3 sm:grid-cols-4 lg:grid-cols-7">
            <div class="card p-3 text-center">
                <p class="font-mono text-xl font-bold text-fg">{{ number_format($stats['total']) }}</p>
                <p class="mt-0.5 text-[11px] text-gray-500">Total Foto</p>
            </div>
            <div class="card p-3 text-center">
                <p class="font-mono text-xl font-bold text-cyan-300">{{ number_format($stats['visible']) }}</p>
                <p class="mt-0.5 text-[11px] text-gray-500">Visible</p>
            </div>
            <div class="card p-3 text-center">
                <p class="font-mono text-xl font-bold text-amber-300">{{ number_format($stats['hidden']) }}</p>
                <p class="mt-0.5 text-[11px] text-gray-500">Hidden</p>
            </div>
            <div class="card p-3 text-center">
                <p class="font-mono text-xl font-bold text-amber-300">{{ number_format($stats['reported']) }}</p>
                <p class="mt-0.5 text-[11px] text-gray-500">Dilaporkan</p>
            </div>
            <div class="card p-3 text-center">
                <p class="font-mono text-xl font-bold text-red-400">{{ number_format($stats['reports']) }}</p>
                <p class="mt-0.5 text-[11px] text-gray-500">Laporan Masuk</p>
            </div>
            <div class="card p-3 text-center">
                <p class="font-mono text-xl font-bold text-cyan-300">{{ number_format($stats['users']) }}</p>
                <p class="mt-0.5 text-[11px] text-gray-500">User</p>
            </div>
            <div class="card p-3 text-center">
                <p class="font-mono text-xl font-bold text-fg">{{ number_format($stats['week']) }}</p>
                <p class="mt-0.5 text-[11px] text-gray-500">Upload 7 Hari</p>
            </div>
        </div>

        {{-- Tabs --}}
        <div class="mt-5 flex flex-wrap items-center gap-2 border-b border-gray-800">
            @foreach ([
                'all' => ['Semua', $stats['total']],
                'visible' => ['Visible', $stats['visible']],
                'hidden' => ['Hidden', $stats['hidden']],
                'reported' => ['Dilaporkan', $stats['reported']],
            ] as $key => $item)
                <a href="{{ route('admin.index', array_filter(['tab' => $key === 'all' ? null : $key, 'q' => $q !== '' ? $q : null, 'sort' => $sort !== 'latest' ? $sort : null])) }}"
                   class="-mb-px border-b-2 px-3 py-2 text-sm font-medium {{ $tab === $key ? 'border-cyan-400 text-fg' : 'border-transparent text-gray-500 hover:text-gray-300' }}">
                    {{ $item[0] }} <span class="ml-1 font-mono text-xs text-gray-500">{{ number_format($item[1]) }}</span>
                </a>
            @endforeach
        </div>

        {{-- Filter --}}
        <form method="GET" action="{{ route('admin.index') }}" class="card mt-4 flex flex-col gap-2 p-3 sm:flex-row sm:items-center">
            @if ($tab !== 'all')
                <input type="hidden" name="tab" value="{{ $tab }}">
            @endif
            <input type="search" name="q" value="{{ $q }}" placeholder="Cari registrasi, uploader, atau maskapai..." class="input flex-1 py-1.5">
            <select name="sort" class="input py-1.5 sm:w-48" aria-label="Urutkan">
                <option value="latest" @selected($sort === 'latest')>Terbaru</option>
                <option value="reports" @selected($sort === 'reports')>Paling Dilaporkan</option>
                <option value="popular" @selected($sort === 'popular')>Paling Populer</option>
                <option value="oldest" @selected($sort === 'oldest')>Terlama</option>
            </select>
            <div class="flex gap-2">
                <button type="submit" class="btn-primary !px-4 !py-1.5">Terapkan</button>
                <a href="{{ route('admin.index') }}" class="btn-outline !px-4 !py-1.5">Reset</a>
            </div>
        </form>

        {{-- Desktop table --}}
        <div class="card mt-4 hidden overflow-x-auto md:block">
            <table class="w-full min-w-[900px] text-sm">
                <thead class="bg-ink-850 text-left text-xs uppercase tracking-wide text-gray-400">
                    <tr>
                        <th class="px-4 py-3">Foto</th>
                        <th class="px-4 py-3">Registrasi</th>
                        <th class="px-4 py-3">Uploader</th>
                        <th class="px-4 py-3">Status</th>
                        <th class="px-4 py-3">Likes</th>
                        <th class="px-4 py-3">Komentar</th>
                        <th class="px-4 py-3">Report</th>
                        <th class="px-4 py-3">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-800">
                    @forelse ($photos as $p)
                        <tr class="hover:bg-ink-850">
                            <td class="px-4 py-2">
                                <a href="{{ route('photos.show', $p) }}">
                                    <img src="{{ photo_url($p->thumbnail_path) }}" alt="" class="h-12 w-16 rounded-sm border border-gray-700 object-cover">
                                </a>
                            </td>
                            <td class="px-4 py-2 font-mono text-cyan-300">{{ $p->registration ?? '—' }}</td>
                            <td class="px-4 py-2 text-gray-300">{{ $p->user->name ?? '—' }}</td>
                            <td class="px-4 py-2">
                                @if ($p->status === 'visible')
                                    <span class="badge-cyan">VISIBLE</span>
                                @else
                                    <span class="badge-amber">HIDDEN</span>
                                @endif
                            </td>
                            <td class="px-4 py-2 font-mono text-gray-300">{{ $p->likes_count }}</td>
                            <td class="px-4 py-2 font-mono text-gray-300">{{ $p->comments_count }}</td>
                            <td class="px-4 py-2 font-mono {{ $p->reports_count >= 3 ? 'font-bold text-red-400' : 'text-gray-300' }}">{{ $p->reports_count }}</td>
                            <td class="px-4 py-2">
                                <x-admin-photo-actions :photo="$p" />
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="8" class="px-4 py-12 text-center text-gray-500">Tidak ada foto yang cocok dengan filter.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        {{-- Mobile cards --}}
        <div class="mt-4 space-y-2 md:hidden">
            @forelse ($photos as $p)
                <div class="card p-3">
                    <div class="flex gap-3">
                        <a href="{{ route('photos.show', $p) }}" class="shrink-0">
                            <img src="{{ photo_url($p->thumbnail_path) }}" alt="" class="h-16 w-20 rounded-sm border border-gray-700 object-cover">
                        </a>
                        <div class="min-w-0 flex-1">
                            <div class="flex items-center justify-between gap-2">
                                <p class="font-mono text-sm font-semibold text-cyan-300">{{ $p->registration ?? '—' }}</p>
                                @if ($p->status === 'visible')
                                    <span class="badge-cyan">VISIBLE</span>
                                @else
                                    <span class="badge-amber">HIDDEN</span>
                                @endif
                            </div>
                            <p class="mt-0.5 truncate text-xs text-gray-400">{{ $p->user->name ?? '—' }}</p>
                            <p class="mt-0.5 font-mono text-[11px] text-gray-500">{{ $p->likes_count }} like &middot; {{ $p->comments_count }} komentar &middot; {{ $p->reports_count }} report</p>
                        </div>
                    </div>
                    <div class="mt-2">
                        <x-admin-photo-actions :photo="$p" />
                    </div>
                </div>
            @empty
                <p class="card p-8 text-center text-sm text-gray-500">Tidak ada foto yang cocok dengan filter.</p>
            @endforelse
        </div>

        <div class="mt-6">
            {{ $photos->links() }}
        </div>
    </div>
</x-app-layout>
