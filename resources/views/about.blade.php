<x-app-layout>
    <x-slot name="title">Tentang AltaraPix</x-slot>
    <x-slot name="description">AltaraPix — galeri &amp; database foto virtual aviation. Pixels in the Clouds.</x-slot>

    <div class="mx-auto max-w-5xl px-4 py-8 sm:px-6 lg:px-8">
        {{-- Hero --}}
        <section class="card relative overflow-hidden p-6 sm:p-10">
            <div class="pointer-events-none absolute -right-20 -top-24 h-64 w-64 rounded-full bg-cyan-500/10 blur-3xl"></div>
            <div class="relative">
                <span class="badge-cyan">Tentang</span>
                <h1 class="mt-3 text-2xl font-bold text-fg sm:text-3xl">AltaraPix</h1>
                <p class="mt-1 font-mono text-sm text-cyan-400">Pixels in the Clouds.</p>
                <p class="mt-4 max-w-2xl text-sm leading-relaxed text-gray-300">
                    Platform galeri &amp; database foto <strong class="text-fg">virtual aviation</strong> — rumah bagi para
                    flight simmer yang mengabadikan momen penerbangan dari simulator. Setiap foto dilengkapi metadata
                    teknis: registrasi, maskapai, tipe pesawat, dan lokasi bandara.
                </p>
                <div class="mt-5 flex flex-wrap gap-2">
                    <a href="{{ route('feed') }}" class="btn-primary">Buka Feed</a>
                    <a href="{{ route('home') }}" class="btn-outline">Jelajahi Galeri</a>
                    <a href="{{ route('photos.create') }}" class="btn-outline">Upload Foto</a>
                </div>
            </div>
        </section>

        {{-- Stats --}}
        <div class="mt-4 grid grid-cols-2 gap-3 sm:grid-cols-4">
            <div class="card p-4 text-center">
                <p class="font-mono text-2xl font-bold text-cyan-300">{{ number_format($stats['photos']) }}</p>
                <p class="mt-1 text-xs text-gray-500">Foto Virtual</p>
            </div>
            <div class="card p-4 text-center">
                <p class="font-mono text-2xl font-bold text-cyan-300">{{ number_format($stats['spotters']) }}</p>
                <p class="mt-1 text-xs text-gray-500">Spotter</p>
            </div>
            <div class="card p-4 text-center">
                <p class="font-mono text-2xl font-bold text-cyan-300">{{ number_format($stats['airlines']) }}</p>
                <p class="mt-1 text-xs text-gray-500">Maskapai</p>
            </div>
            <div class="card p-4 text-center">
                <p class="font-mono text-2xl font-bold text-cyan-300">{{ number_format($stats['airports']) }}</p>
                <p class="mt-1 text-xs text-gray-500">Bandara</p>
            </div>
        </div>

        {{-- Fitur --}}
        <section class="mt-8">
            <h2 class="text-sm font-semibold uppercase tracking-wide text-gray-400">Apa yang bisa kamu lakukan</h2>
            <div class="mt-3 grid gap-3 sm:grid-cols-2 lg:grid-cols-4">
                <div class="card p-4">
                    <span class="flex h-9 w-9 items-center justify-center rounded-sm bg-cyan-500/15 text-cyan-300">
                        <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M4 6a2 2 0 012-2h2a2 2 0 012 2v12a2 2 0 01-2 2H6a2 2 0 01-2-2V6zM14 6a2 2 0 012-2h2a2 2 0 012 2v12a2 2 0 01-2 2h-2a2 2 0 01-2-2V6z"/></svg>
                    </span>
                    <h3 class="mt-3 text-sm font-semibold text-fg">Feed</h3>
                    <p class="mt-1 text-xs leading-relaxed text-gray-400">Foto virtual tampil full-screen. Swipe satu per satu, like, komentar, bagikan, dan simpan.</p>
                </div>
                <div class="card p-4">
                    <span class="flex h-9 w-9 items-center justify-center rounded-sm bg-amber-500/15 text-amber-300">
                        <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M4 16v2a2 2 0 002 2h12a2 2 0 002-2v-2M12 4v12m0-12l-4 4m4-4l4 4"/></svg>
                    </span>
                    <h3 class="mt-3 text-sm font-semibold text-fg">Upload</h3>
                    <p class="mt-1 text-xs leading-relaxed text-gray-400">Bagikan screenshot simulator terbaikmu. Langsung tayang setelah diunggah.</p>
                </div>
                <div class="card p-4">
                    <span class="flex h-9 w-9 items-center justify-center rounded-sm bg-cyan-500/15 text-cyan-300">
                        <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0z"/></svg>
                    </span>
                    <h3 class="mt-3 text-sm font-semibold text-fg">Profil &amp; Follow</h3>
                    <p class="mt-1 text-xs leading-relaxed text-gray-400">Halaman profil publik dengan statistik, ikuti spotter favorit, dan pantau feed Following.</p>
                </div>
                <div class="card p-4">
                    <span class="flex h-9 w-9 items-center justify-center rounded-sm bg-cyan-500/15 text-cyan-300">
                        <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M7 7h10M7 12h10M7 17h6M4 5a1 1 0 011-1h14a1 1 0 011 1v14a1 1 0 01-1 1H5a1 1 0 01-1-1V5z"/></svg>
                    </span>
                    <h3 class="mt-3 text-sm font-semibold text-fg">Metadata</h3>
                    <p class="mt-1 text-xs leading-relaxed text-gray-400">Registrasi, maskapai, tipe pesawat, bandara, dan peta lokasi — tercatat rapi.</p>
                </div>
            </div>
        </section>

        {{-- Cara upload + Pedoman --}}
        <div class="mt-8 grid gap-4 lg:grid-cols-2">
            <section class="card p-6">
                <h2 class="text-sm font-semibold uppercase tracking-wide text-gray-400">Cara Upload</h2>
                <ol class="mt-4 space-y-3 text-sm text-gray-300">
                    <li class="flex gap-3">
                        <span class="mono shrink-0 text-xs">01</span>
                        <span>Pilih screenshot (JPG/PNG, maks 5MB).</span>
                    </li>
                    <li class="flex gap-3">
                        <span class="mono shrink-0 text-xs">02</span>
                        <span>Isi nama maskapai, tipe pesawat, bandara, dan registrasi.</span>
                    </li>
                    <li class="flex gap-3">
                        <span class="mono shrink-0 text-xs">03</span>
                        <span>Klik Upload — foto langsung tayang di galeri &amp; feed.</span>
                    </li>
                </ol>
            </section>

            <section class="card p-6">
                <h2 class="text-sm font-semibold uppercase tracking-wide text-gray-400">Pedoman Singkat</h2>
                <ul class="mt-4 space-y-2 text-sm text-gray-300">
                    <li class="flex gap-2"><span class="text-cyan-400">&bull;</span> Semua foto adalah virtual aviation (simulator).</li>
                    <li class="flex gap-2"><span class="text-cyan-400">&bull;</span> Isi metadata sejujurnya: registrasi, maskapai, tipe, bandara.</li>
                    <li class="flex gap-2"><span class="text-cyan-400">&bull;</span> Jangan spam atau upload ulang foto yang sama.</li>
                    <li class="flex gap-2"><span class="text-cyan-400">&bull;</span> Foto yang dilaporkan 3&times; akan otomatis disembunyikan.</li>
                    <li class="flex gap-2"><span class="text-cyan-400">&bull;</span> Hormati sesama spotter di komentar.</li>
                </ul>
            </section>
        </div>

        {{-- Komunitas + Support --}}
        <div class="mt-4 grid items-start gap-4 lg:grid-cols-2">
            <section class="card p-6">
                <h2 class="text-sm font-semibold uppercase tracking-wide text-gray-400">Komunitas</h2>
                <p class="mt-2 text-sm text-gray-300">
                    Bergabunglah dengan Grup WhatsApp kami untuk diskusi, berbagi foto, dan informasi lainnya.
                </p>
                <a href="https://chat.whatsapp.com/H6OEm9Y3PKB8VNOl4Yxwoi" target="_blank" rel="noopener" class="btn-primary mt-4">
                    <svg class="h-4 w-4" fill="currentColor" viewBox="0 0 24 24"><path d="M17.472 14.382c-.297-.149-1.758-.867-2.03-.967-.273-.099-.471-.148-.67.15-.197.297-.767.966-.94 1.164-.173.199-.347.223-.644.075-.297-.15-1.255-.463-2.39-1.475-.883-.788-1.48-1.761-1.653-2.059-.173-.297-.018-.458.13-.606.134-.133.298-.347.446-.52.149-.174.198-.298.298-.497.099-.198.05-.371-.025-.52-.075-.149-.669-1.612-.916-2.207-.242-.579-.487-.5-.669-.51-.173-.008-.371-.01-.57-.01-.198 0-.52.074-.792.372-.272.297-1.04 1.016-1.04 2.479 0 1.462 1.065 2.875 1.213 3.074.149.198 2.096 3.2 5.077 4.487.709.306 1.262.489 1.694.625.712.227 1.36.195 1.871.118.571-.085 1.758-.719 2.006-1.413.248-.694.248-1.289.173-1.413-.074-.124-.272-.198-.57-.347m-5.421 7.403h-.004a9.87 9.87 0 01-5.031-1.378l-.361-.214-3.741.982.998-3.648-.235-.374a9.86 9.86 0 01-1.51-5.26c.001-5.45 4.436-9.884 9.888-9.884 2.64 0 5.122 1.03 6.988 2.898a9.825 9.825 0 012.893 6.994c-.003 5.45-4.437 9.884-9.885 9.884m8.413-18.297A11.815 11.815 0 0012.05 0C5.495 0 .16 5.335.157 11.892c0 2.096.547 4.142 1.588 5.945L.057 24l6.305-1.654a11.882 11.882 0 005.683 1.448h.005c6.554 0 11.89-5.335 11.893-11.893a11.821 11.821 0 00-3.48-8.413Z"/></svg>
                    Gabung Grup WhatsApp
                </a>
                <p class="mt-4 text-xs text-gray-500">
                    Ada bug atau ide fitur? Sapa kami di
                    <a href="https://discord.gg/XpQk9EUz" target="_blank" rel="noopener" class="text-cyan-400 hover:underline">Discord Developer</a>.
                </p>
            </section>

            <section id="support" class="card p-6">
                <h2 class="text-sm font-semibold uppercase tracking-wide text-gray-400">Support AltaraPix</h2>
                <p class="mt-2 text-sm text-gray-300">
                    AltaraPix berjalan di server yang kami biayai sendiri. Donasi Anda membantu menjaga:
                </p>
                <ul class="mt-3 space-y-1.5 text-sm text-gray-300">
                    <li class="flex gap-2"><span class="text-amber-400">&bull;</span> Server &amp; aplikasi</li>
                    <li class="flex gap-2"><span class="text-amber-400">&bull;</span> Penyimpanan foto</li>
                    <li class="flex gap-2"><span class="text-amber-400">&bull;</span> Domain &amp; pengembangan</li>
                </ul>
                <div class="mt-4 flex flex-col items-start gap-4 sm:flex-row sm:items-center">
                    <div class="rounded-sm border border-gray-700 bg-white p-2">
                        <img src="{{ asset('images/qris.png') }}" alt="QRIS Donasi" class="h-36 w-36 object-contain">
                    </div>
                    <div class="text-sm text-gray-400">
                        <p class="text-gray-200">Scan QRIS untuk berdonasi.</p>
                        <p class="mt-1 text-xs">Terima kasih atas dukungan Anda! 🙏</p>
                    </div>
                </div>
            </section>
        </div>
    </div>
</x-app-layout>
