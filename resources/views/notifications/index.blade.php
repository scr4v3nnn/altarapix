<x-app-layout>
    <x-slot name="title">Notifikasi | AltaraPix</x-slot>

    <div class="mx-auto max-w-2xl px-4 py-8 sm:px-6 lg:px-8">
        <h1 class="text-xl font-bold text-fg">Notifikasi</h1>
        <p class="mt-1 text-sm text-gray-500">Aktivitas yang berhubungan dengan kamu.</p>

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
    </div>
</x-app-layout>
