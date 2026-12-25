<div class="btn-group cloud-aksi">
    <a wire:navigate href="{{ route('template-cloud-host.edit', $row->id) }}" class="btn btn-sm btn-outline-primary" title="Edit" aria-label="Edit {{ $row->name }}"><i class="fa fa-edit"></i></a>
    @if($row->zip_url)
        <a href="{{ $row->zip_url }}" target="_blank" rel="noopener" class="btn btn-sm btn-light border" title="Unduh ZIP" aria-label="Unduh ZIP {{ $row->name }}"><i class="fa fa-download"></i></a>
    @endif
    <button type="button" class="btn btn-sm btn-light border" title="{{ $row->is_active ? 'Nonaktifkan' : 'Aktifkan' }}" aria-label="{{ $row->is_active ? 'Nonaktifkan' : 'Aktifkan' }} {{ $row->name }}"
        data-cloud-aksi="{{ route('template-cloud-host.toggle', $row->id) }}" data-judul="{{ $row->is_active ? 'Nonaktifkan' : 'Aktifkan' }} {{ $row->name }}?"
        data-teks="{{ $row->is_active ? 'Produk hilang dari toko, dan klien yang sudah membeli juga tidak bisa mengunduhnya.' : 'Produk akan tampil di toko semua klien.' }}"><i class="fa fa-power-off"></i></button>
    <button type="button" class="btn btn-sm btn-outline-danger" title="Hapus" aria-label="Hapus {{ $row->name }}" data-metode="DELETE"
        data-cloud-aksi="{{ route('template-cloud-host.destroy', $row->id) }}" data-judul="Hapus {{ $row->name }}?" data-teks="Riwayat pemasangan produk ini ikut terhapus dan tidak bisa dikembalikan."><i class="fa fa-trash"></i></button>
</div>
