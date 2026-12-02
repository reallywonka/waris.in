@props([
    'item',
    'label' => 'Hapus',
    'fullWidth' => false,
    'buttonClass' => null,
])

@php
    $isLocked = $item->status === 'locked';
    $title = addslashes($item->title);
    $confirmMessage = $isLocked
        ? "Barang \"{$title}\" berstatus Terkunci karena sudah ada peminat yang disetujui. Yakin ingin menghapusnya?"
        : "Yakin ingin menghapus barang \"{$title}\"?";
    $confirmTitle = $isLocked ? 'Hapus Barang Terkunci?' : 'Hapus Barang Ini?';
    $confirmNote = $isLocked
        ? 'Pastikan COD sudah selesai atau dibatalkan. Jika dihapus, riwayat pengajuan dan info kontak COD di halaman Pengajuan Saya milik peminat juga ikut terhapus.'
        : 'Listing barang beserta riwayat peminatnya akan dihapus permanen dari waris.in.';
    $defaultClass = $fullWidth
        ? 'w-full py-2.5 px-4 rounded-xl text-waris-danger hover:text-waris-danger-hover bg-waris-danger-soft hover:bg-waris-danger-border/40 border border-waris-danger-border text-xs font-bold transition-colors cursor-pointer flex items-center justify-center space-x-1.5'
        : 'px-3 py-1.5 rounded-xl text-waris-danger hover:text-waris-danger-hover bg-waris-danger-soft hover:bg-waris-danger-border/40 border border-waris-danger-border text-xs font-bold transition-colors cursor-pointer inline-flex items-center space-x-1';
@endphp

<form method="POST"
      action="{{ route('items.destroy', $item) }}"
      data-confirm="{{ $confirmMessage }}"
      data-confirm-title="{{ $confirmTitle }}"
      data-confirm-button="Ya, Hapus Barang"
      data-confirm-color="rose"
      data-confirm-icon="trash"
      data-confirm-note="{{ $confirmNote }}"
      class="{{ $fullWidth ? 'w-full' : 'inline-flex' }}">
    @csrf
    @method('DELETE')
    <button type="submit"
            class="{{ $buttonClass ?? $defaultClass }}"
            title="Hapus Barang">
        <x-icon name="trash" class="w-3.5 h-3.5 text-waris-danger shrink-0" />
        @if ($label !== '')
            <span>{{ $label }}</span>
        @endif
    </button>
</form>
