@props(['photo'])

<div class="flex flex-wrap items-center gap-2">
    @if ($photo->status === 'hidden')
        <form method="POST" action="{{ route('admin.photos.unhide', $photo) }}">
            @csrf
            @method('PATCH')
            <button type="submit" class="btn-outline !px-2.5 !py-1 text-xs">Unhide</button>
        </form>
    @else
        <form method="POST" action="{{ route('admin.photos.hide', $photo) }}">
            @csrf
            @method('PATCH')
            <button type="submit" class="btn-outline !px-2.5 !py-1 text-xs">Hide</button>
        </form>
    @endif

    <x-confirm-modal :action="route('admin.photos.destroy', $photo)" method="DELETE" title="Hapus foto permanen?" confirm="Hapus permanen">
        <x-slot name="trigger">
            <button type="button" class="btn-danger !px-2.5 !py-1 text-xs">Hapus</button>
        </x-slot>

        <p>
            Foto <span class="font-mono text-cyan-300">{{ $photo->registration ?? '—' }}</span>
            oleh {{ $photo->user->name ?? '—' }} bakal dihapus permanen — file asli, thumbnail, varian feed, plus like/komentar/report ikut terhapus.
        </p>

        <label for="reason-{{ $photo->id }}" class="mt-3 block text-xs text-gray-400">Alasan (dikirim ke uploader):</label>
        <select id="reason-{{ $photo->id }}" name="reason" class="input mt-1 w-full py-1.5 text-sm">
            <option value="Melanggar pedoman komunitas">Melanggar pedoman komunitas</option>
            <option value="Spam / duplikat">Spam / duplikat</option>
            <option value="Bukan foto virtual aviation">Bukan foto virtual aviation</option>
            <option value="Kualitas tidak memadai">Kualitas tidak memadai</option>
            <option value="Lainnya">Lainnya</option>
        </select>
    </x-confirm-modal>
</div>
