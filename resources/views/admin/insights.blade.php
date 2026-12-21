<x-app-layout>
    <x-slot name="title">Insights | Control Tower</x-slot>

    <div class="mx-auto max-w-7xl px-4 py-6 sm:px-6 lg:px-8">
        <div class="flex flex-wrap items-center justify-between gap-3">
            <div>
                <h1 class="text-xl font-bold text-fg">Insights</h1>
                <p class="mt-1 text-sm text-gray-500">Apa yang orang cari &amp; halaman yang nggak ketemu.</p>
            </div>
            <div class="flex flex-wrap gap-2">
                <a href="{{ route('admin.users') }}" class="btn-outline !py-1.5">User</a>
                <a href="{{ route('admin.comments') }}" class="btn-outline !py-1.5">Komentar</a>
                <a href="{{ route('admin.index') }}" class="btn-outline !py-1.5">&larr; Moderasi</a>
            </div>
        </div>

        {{-- Range --}}
        <div class="mt-5 flex flex-wrap items-center gap-2">
            <span class="text-xs uppercase tracking-wide text-gray-500">Rentang:</span>
            @foreach (['7' => '7 Hari', '30' => '30 Hari', 'all' => 'Semua'] as $key => $label)
                <a href="{{ route('admin.insights', ['range' => $key]) }}"
                   class="rounded-sm px-3 py-1 text-xs font-semibold {{ (string) $key === $range ? 'bg-cyan-500 text-black' : 'border border-gray-700 text-gray-400 hover:text-fg' }}">{{ $label }}</a>
            @endforeach
        </div>

        {{-- Stats --}}
        <div class="mt-4 grid grid-cols-2 gap-3 sm:grid-cols-3 lg:grid-cols-6">
            <div class="card p-3 text-center">
                <p class="font-mono text-xl font-bold text-cyan-300">{{ number_format($stats['search_total']) }}</p>
                <p class="mt-0.5 text-[11px] text-gray-500">Pencarian</p>
            </div>
            <div class="card p-3 text-center">
                <p class="font-mono text-xl font-bold text-amber-300">{{ number_format($stats['not_found_total']) }}</p>
                <p class="mt-0.5 text-[11px] text-gray-500">404 Hits</p>
            </div>
            <div class="card p-3 text-center">
                <p class="font-mono text-xl font-bold text-fg">{{ number_format($stats['users']) }}</p>
                <p class="mt-0.5 text-[11px] text-gray-500">User</p>
            </div>
            <div class="card p-3 text-center">
                <p class="font-mono text-xl font-bold text-fg">{{ number_format($stats['photos']) }}</p>
                <p class="mt-0.5 text-[11px] text-gray-500">Foto</p>
            </div>
            <div class="card p-3 text-center">
                <p class="font-mono text-xl font-bold text-amber-300">{{ number_format($stats['views']) }}</p>
                <p class="mt-0.5 text-[11px] text-gray-500">Total Views</p>
            </div>
            <div class="card p-3 text-center">
                <p class="font-mono text-xl font-bold text-cyan-300">{{ number_format($stats['photos_week']) }}</p>
                <p class="mt-0.5 text-[11px] text-gray-500">Foto 7 Hari</p>
            </div>
        </div>

        {{-- Top empty searches --}}
        <div class="card mt-5 p-4">
            <h2 class="text-sm font-semibold uppercase tracking-wide text-gray-400">Pencarian Kosong Teratas</h2>
            <p class="mt-1 text-xs text-gray-500">Kata kunci yang dicari tapi hasilnya 0 &rarr; sinyal konten/fitur yang dibutuhkan.</p>
            @if ($emptySearches->isEmpty())
                <p class="py-6 text-center text-sm text-gray-500">Nggak ada pencarian kosong di rentang ini. 🎉</p>
            @else
                <div class="mt-3 flex flex-wrap gap-2">
                    @foreach ($emptySearches as $s)
                        <span class="inline-flex items-center gap-2 rounded-sm border border-amber-500/40 bg-amber-500/10 px-2.5 py-1 font-mono text-xs text-amber-300">
                            {{ $s->query }}
                            <span class="rounded-sm bg-amber-500/20 px-1 text-[10px] font-bold text-amber-200">{{ $s->empty_searches }}&times;</span>
                        </span>
                    @endforeach
                </div>
            @endif
        </div>

        <div class="mt-5 grid gap-5 lg:grid-cols-2">
            <div class="card p-4">
                <h2 class="text-sm font-semibold uppercase tracking-wide text-gray-400">Kata Kunci Pencarian</h2>
                <p class="mt-1 text-xs text-gray-500">"Kosong" = search yang hasilnya 0.</p>
                <div class="mt-3 max-h-[520px] overflow-auto">
                    <table class="w-full text-sm">
                        <thead class="text-left text-xs uppercase text-gray-500">
                            <tr>
                                <th class="sticky top-0 bg-ink-900 py-2">Kata kunci</th>
                                <th class="sticky top-0 bg-ink-900 py-2 text-right">Cari</th>
                                <th class="sticky top-0 bg-ink-900 py-2 text-right">Kosong</th>
                                <th class="sticky top-0 bg-ink-900 py-2 text-right">Terakhir</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-gray-800">
                            @forelse ($searches as $s)
                                <tr>
                                    <td class="py-2 font-mono text-gray-200">{{ $s->query }}</td>
                                    <td class="py-2 text-right font-mono text-gray-300">{{ $s->searches }}</td>
                                    <td class="py-2 text-right font-mono {{ $s->empty_searches > 0 ? 'font-bold text-amber-400' : 'text-gray-600' }}">{{ $s->empty_searches }}</td>
                                    <td class="py-2 text-right font-mono text-xs text-gray-500">{{ \Illuminate\Support\Carbon::parse($s->last_searched_at ?? now())->diffForHumans() }}</td>
                                </tr>
                            @empty
                                <tr><td colspan="4" class="py-8 text-center text-gray-500">Belum ada pencarian di rentang ini.</td></tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>

            <div class="card p-4">
                <h2 class="text-sm font-semibold uppercase tracking-wide text-gray-400">404 &mdash; Halaman Tak Ditemukan</h2>
                <p class="mt-1 text-xs text-gray-500">Path yang sering 404 = orang harap halaman itu ada.</p>
                <div class="mt-3 max-h-[520px] overflow-auto">
                    <table class="w-full text-sm">
                        <thead class="text-left text-xs uppercase text-gray-500">
                            <tr>
                                <th class="sticky top-0 bg-ink-900 py-2">Path</th>
                                <th class="sticky top-0 bg-ink-900 py-2 text-right">Hits</th>
                                <th class="sticky top-0 bg-ink-900 py-2 text-right">Terakhir</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-gray-800">
                            @forelse ($notFounds as $n)
                                <tr>
                                    <td class="max-w-[220px] truncate py-2 font-mono text-gray-200" title="{{ $n->path }}">{{ $n->path }}</td>
                                    <td class="py-2 text-right font-mono text-gray-300">{{ $n->hits }}</td>
                                    <td class="py-2 text-right font-mono text-xs text-gray-500">{{ $n->last_seen_at?->diffForHumans() ?? '—' }}</td>
                                </tr>
                            @empty
                                <tr><td colspan="3" class="py-8 text-center text-gray-500">Belum ada 404 di rentang ini.</td></tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

        {{-- Reset logs --}}
        <div class="card mt-5 p-4">
            <h2 class="text-sm font-semibold uppercase tracking-wide text-gray-400">Reset Log</h2>
            <p class="mt-1 text-xs text-gray-500">Bersihkan data insights kalau udah numpuk. Nggak bisa dibalikin.</p>
            <div class="mt-3 flex flex-wrap gap-2">
                <x-confirm-modal :action="route('admin.insights.reset')" title="Reset log pencarian?" confirm="Reset pencarian">
                    <x-slot name="trigger">
                        <button type="button" class="btn-outline !px-3 !py-1.5 text-xs">Reset Pencarian</button>
                    </x-slot>
                    <input type="hidden" name="type" value="search">
                    <p>Semua log kata kunci pencarian bakal dihapus.</p>
                </x-confirm-modal>

                <x-confirm-modal :action="route('admin.insights.reset')" title="Reset log 404?" confirm="Reset 404">
                    <x-slot name="trigger">
                        <button type="button" class="btn-outline !px-3 !py-1.5 text-xs">Reset 404</button>
                    </x-slot>
                    <input type="hidden" name="type" value="notfound">
                    <p>Semua log halaman 404 bakal dihapus.</p>
                </x-confirm-modal>

                <x-confirm-modal :action="route('admin.insights.reset')" title="Reset semua log?" confirm="Reset semua">
                    <x-slot name="trigger">
                        <button type="button" class="btn-danger !px-3 !py-1.5 text-xs">Reset Semua</button>
                    </x-slot>
                    <input type="hidden" name="type" value="all">
                    <p>Log pencarian <strong>dan</strong> log 404 bakal dihapus semua.</p>
                </x-confirm-modal>
            </div>
        </div>
    </div>
</x-app-layout>
