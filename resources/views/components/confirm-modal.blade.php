@props(['action', 'method' => 'POST', 'title' => 'Konfirmasi', 'confirm' => 'Ya, lanjutkan', 'danger' => true])

<div x-data="{ open: false }" class="inline-block" @keydown.escape.window="open = false">
    <span @click="open = true" class="contents">{{ $trigger }}</span>

    <template x-teleport="body">
        <div x-show="open" x-transition.opacity class="fixed inset-0 z-50 flex items-center justify-center px-4" style="display: none">
            <div class="fixed inset-0 bg-black/70" @click="open = false"></div>

            <div class="card relative z-10 w-full max-w-md p-5 text-left shadow-xl shadow-black/50">
                <h3 class="text-base font-semibold text-fg">{{ $title }}</h3>

                <form method="POST" action="{{ $action }}" class="mt-3">
                    @csrf
                    @if (strtoupper($method) !== 'POST')
                        @method($method)
                    @endif

                    <div class="text-sm text-gray-300">{{ $slot }}</div>

                    <div class="mt-5 flex justify-end gap-2">
                        <button type="button" @click="open = false" class="btn-outline !px-3 !py-1.5">Batal</button>
                        <button type="submit" class="{{ $danger ? 'btn-danger' : 'btn-primary' }} !px-3 !py-1.5">{{ $confirm }}</button>
                    </div>
                </form>
            </div>
        </div>
    </template>
</div>
