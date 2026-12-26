<x-feed-layout>
    <x-slot name="title">{{ $scope === 'following' ? 'Following' : 'For You' }} · Feed | AltaraPix</x-slot>

    <div class="relative h-[100dvh] w-full overflow-hidden bg-ink-950">
        {{-- Top bar --}}
        <header class="absolute inset-x-0 top-0 z-30 flex items-center justify-between gap-2 px-4 py-3">
            <a href="{{ route('home') }}" class="flex shrink-0 items-center gap-2">
                <svg class="h-6 w-6 text-cyan-400" viewBox="0 0 24 24" fill="currentColor"><path d="M21.5 15.5v-2l-8.5-5V3.5A1.5 1.5 0 0011.5 2a1.5 1.5 0 00-1.5 1.5v5l-8.5 5v2l8.5-2.5v5.5l-2 1.5V21l3.5-1 3.5 1v-1.5l-2-1.5V13l8.5 2.5z"/></svg>
                <span class="relative inline-block font-display text-2xl font-bold leading-none text-fg">Altara<span class="text-cyan-400">Pix</span><x-event-hat class="-right-1.5 -top-1.5 -z-10 h-6 w-7 rotate-[12deg]" /></span>
            </a>

            <div class="sketch-tabs">
                <a href="{{ route('feed', ['scope' => 'for_you']) }}" class="sketch-tab {{ $scope === 'for_you' ? 'is-active' : '' }}">For You</a>
                <a href="{{ route('feed', ['scope' => 'following']) }}" class="sketch-tab {{ $scope === 'following' ? 'is-active' : '' }}">Following</a>
            </div>

            <a href="{{ route('home') }}" class="sketch-btn h-9 w-9" title="Galeri" aria-label="Galeri">
                <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M4 6a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2H6a2 2 0 01-2-2V6zM14 6a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2h-2a2 2 0 01-2-2V6zM4 16a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2H6a2 2 0 01-2-2v-2zM14 16a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2h-2a2 2 0 01-2-2v-2z"/></svg>
            </a>
        </header>

        @if ($needsLogin)
            <div class="flex h-full items-center justify-center px-6">
                <div class="card w-full max-w-sm rotate-[-0.6deg] p-6 text-center">
                    <p class="text-2xl font-bold text-fg">Login untuk melihat Following</p>
                    <p class="mt-1 text-sm text-gray-400">Ikuti spotter favoritmu dan lihat foto mereka di sini.</p>
                    <div class="mt-4 flex justify-center gap-2">
                        <a href="{{ route('login') }}" class="btn-primary">Login</a>
                        <a href="{{ route('feed', ['scope' => 'for_you']) }}" class="btn-outline">For You</a>
                    </div>
                </div>
            </div>
        @elseif ($photos->isEmpty())
            <div class="flex h-full items-center justify-center px-6">
                <div class="card w-full max-w-sm rotate-[0.5deg] p-6 text-center">
                    @if ($scope === 'following')
                        <p class="text-2xl font-bold text-fg">Belum ada foto dari yang kamu follow</p>
                        <p class="mt-1 text-sm text-gray-400">Jelajahi galeri dan follow spotter yang kamu suka.</p>
                        <a href="{{ route('home') }}" class="btn-primary mt-4">Jelajahi Galeri</a>
                    @else
                        <p class="text-2xl font-bold text-fg">Belum ada foto di feed</p>
                        <p class="mt-1 text-sm text-gray-400">Jadilah yang pertama upload.</p>
                        <a href="{{ route('photos.create') }}" class="btn-primary mt-4">Upload Foto</a>
                    @endif
                </div>
            </div>
        @else
            <div id="feed-scroll" class="feed-scroll h-[100dvh] snap-y snap-mandatory overflow-y-scroll overscroll-contain" data-next-page="{{ $photos->nextPageUrl() }}">
                @foreach ($photos as $photo)
                    @include('feed.partials.item', [
                        'photo' => $photo,
                        'liked' => in_array($photo->id, $likedIds),
                        'saved' => in_array($photo->id, $savedIds),
                    ])
                @endforeach
                <div id="feed-sentinel" class="h-px w-full snap-end"></div>
            </div>
        @endif

        {{-- Comments bottom sheet --}}
        <div id="comment-sheet" class="fixed inset-0 z-50 hidden">
            <div class="absolute inset-0 bg-black/50" data-sheet-close></div>
            <div class="sketch-sheet absolute inset-x-0 bottom-0 mx-auto flex max-h-[78dvh] w-full max-w-lg flex-col overflow-hidden">
                <div class="ink-divider-b flex items-center justify-between px-4 py-3">
                    <h3 class="text-2xl font-bold text-fg" id="sheet-title">Komentar</h3>
                    <button type="button" data-sheet-close class="flex h-8 w-8 items-center justify-center text-gray-400 hover:text-fg" aria-label="Tutup">
                        <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12"/></svg>
                    </button>
                </div>
                <div id="sheet-body" class="flex-1 overflow-y-auto px-4 py-3"></div>
            </div>
        </div>

        <div id="feed-toast" class="card pointer-events-none fixed left-1/2 top-5 z-[60] -translate-x-1/2 px-4 py-2 text-sm text-fg opacity-0 transition-opacity duration-200"></div>
    </div>

    @push('scripts')
    <script>
    (function () {
        var csrfMeta = document.querySelector('meta[name="csrf-token"]');
        var csrf = csrfMeta ? csrfMeta.content : '';
        var loginUrl = '{{ route('login') }}';
        var toastEl = document.getElementById('feed-toast');
        var toastTimer = null;

        function toast(msg) {
            if (!toastEl) return;
            toastEl.textContent = msg;
            toastEl.style.opacity = '1';
            clearTimeout(toastTimer);
            toastTimer = setTimeout(function () { toastEl.style.opacity = '0'; }, 2200);
        }

        async function postJson(url, body) {
            var res = await fetch(url, {
                method: 'POST',
                headers: {
                    'X-CSRF-TOKEN': csrf,
                    'Accept': 'application/json',
                    'X-Requested-With': 'XMLHttpRequest'
                },
                body: body || null
            });
            if (res.status === 401) {
                window.location.href = loginUrl;
                throw new Error('unauthenticated');
            }
            if (res.redirected) {
                window.location.href = res.url;
                throw new Error('redirected');
            }
            if (!res.ok) throw new Error('HTTP ' + res.status);
            return res.json();
        }

        // ---- Action bar: like / save / share / comment ----
        document.addEventListener('click', async function (e) {
            var btn = e.target.closest('[data-action]');
            if (!btn) return;
            var action = btn.getAttribute('data-action');
            var item = btn.closest('.feed-item');
            if (!item) return;

            if (action === 'like') {
                if (btn.disabled) return;
                btn.disabled = true;
                try {
                    var data = await postJson(btn.getAttribute('data-url'));
                    btn.setAttribute('data-liked', data.liked ? '1' : '0');
                    var icon = btn.querySelector('.js-like-icon');
                    if (icon) {
                        icon.setAttribute('fill', data.liked ? 'currentColor' : 'none');
                        icon.classList.toggle('text-red-500', data.liked);
                    }
                    var c = btn.querySelector('.js-like-count');
                    if (c) c.textContent = data.likes_count;
                } catch (err) { toast('Gagal like, coba lagi.'); }
                btn.disabled = false;
            }

            if (action === 'save') {
                if (btn.disabled) return;
                btn.disabled = true;
                try {
                    var data = await postJson(btn.getAttribute('data-url'));
                    btn.setAttribute('data-saved', data.saved ? '1' : '0');
                    var icon = btn.querySelector('.js-save-icon');
                    if (icon) {
                        icon.setAttribute('fill', data.saved ? 'currentColor' : 'none');
                        icon.classList.toggle('text-amber-500', data.saved);
                    }
                    var lbl = btn.querySelector('.js-save-label');
                    if (lbl) lbl.textContent = data.saved ? 'Disimpan' : 'Simpan';
                    toast(data.saved ? 'Disimpan.' : 'Simpan dibatalkan.');
                } catch (err) { toast('Gagal menyimpan, coba lagi.'); }
                btn.disabled = false;
            }

            if (action === 'share') {
                var url = btn.getAttribute('data-url');
                var title = btn.getAttribute('data-title') || 'AltaraPix';
                if (navigator.share) {
                    try { await navigator.share({ title: title, url: url }); return; } catch (err) { /* cancelled */ }
                }
                try {
                    await navigator.clipboard.writeText(url);
                    toast('Link disalin.');
                } catch (err) { toast('Salin manual: ' + url); }
            }

            if (action === 'comment') {
                openSheet(btn.getAttribute('data-comments-url'), item.getAttribute('data-photo-id'));
            }
        });

        // ---- Comments sheet ----
        var sheet = document.getElementById('comment-sheet');
        var sheetBody = document.getElementById('sheet-body');
        var sheetTitle = document.getElementById('sheet-title');
        var activePhotoId = null;

        function openSheet(url, photoId) {
            if (!sheet || !sheetBody) return;
            activePhotoId = photoId;
            sheetBody.innerHTML = '<p class="py-8 text-center text-sm text-gray-500">Memuat komentar...</p>';
            sheet.classList.remove('hidden');
            fetch(url, { headers: { 'Accept': 'application/json', 'X-Requested-With': 'XMLHttpRequest' } })
                .then(function (r) { if (!r.ok) throw new Error(); return r.json(); })
                .then(function (data) {
                    sheetBody.innerHTML = data.html || '';
                    if (sheetTitle) sheetTitle.textContent = 'Komentar (' + (data.comments_count || 0) + ')';
                })
                .catch(function () {
                    sheetBody.innerHTML = '<p class="py-8 text-center text-sm text-red-400">Gagal memuat komentar.</p>';
                });
        }

        function closeSheet() {
            if (sheet) sheet.classList.add('hidden');
            activePhotoId = null;
        }

        document.addEventListener('click', function (e) {
            if (e.target.closest('[data-sheet-close]')) closeSheet();
        });

        document.addEventListener('submit', async function (e) {
            var form = e.target.closest('form[data-comment-form]');
            if (!form) return;
            e.preventDefault();
            var pid = form.getAttribute('data-photo-id') || activePhotoId;
            var submitBtn = form.querySelector('button[type="submit"]');
            if (submitBtn) submitBtn.disabled = true;
            try {
                var fd = new FormData(form);
                var data = await postJson(form.getAttribute('data-store-url'), fd);
                if (sheetBody && data.html !== undefined) sheetBody.innerHTML = data.html;
                if (sheetTitle) sheetTitle.textContent = 'Komentar (' + (data.comments_count || 0) + ')';
                if (pid) {
                    var counter = document.querySelector('.feed-item[data-photo-id="' + pid + '"] .js-comment-count');
                    if (counter) counter.textContent = data.comments_count;
                }
            } catch (err) {
                toast('Gagal mengirim komentar.');
                if (submitBtn) submitBtn.disabled = false;
            }
        });

        // ---- Infinite scroll ----
        var scrollEl = document.getElementById('feed-scroll');
        var sentinel = document.getElementById('feed-sentinel');

        if (scrollEl && sentinel) {
            var nextUrl = scrollEl.getAttribute('data-next-page') || '';
            var loading = false;

            async function loadMore() {
                if (loading || !nextUrl) return;
                loading = true;
                try {
                    var url = nextUrl + (nextUrl.indexOf('?') === -1 ? '?' : '&') + 'partial=1';
                    var res = await fetch(url, { headers: { 'Accept': 'application/json', 'X-Requested-With': 'XMLHttpRequest' } });
                    var data = await res.json();
                    if (data.html) sentinel.insertAdjacentHTML('beforebegin', data.html);
                    nextUrl = data.has_more ? (data.next_page || '') : '';
                } catch (err) { /* silent */ }
                loading = false;
            }

            // Fallback: plain scroll listener (works in all browsers/tabs).
            scrollEl.addEventListener('scroll', function () {
                if (scrollEl.scrollTop + scrollEl.clientHeight >= scrollEl.scrollHeight - 700) loadMore();
            }, { passive: true });

            if ('IntersectionObserver' in window) {
                var io = new IntersectionObserver(function (entries) {
                    if (entries[0].isIntersecting) loadMore();
                }, { root: scrollEl, rootMargin: '600px 0px' });

                io.observe(sentinel);
            }
        }
    })();
    </script>
    @endpush
</x-feed-layout>
