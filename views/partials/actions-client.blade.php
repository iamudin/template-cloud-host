<div class="btn-group cloud-aksi">
    <a wire:navigate href="{{ route('template-cloud-host.activity', ['klien' => $client->id]) }}" class="btn btn-sm btn-outline-primary" title="Riwayat" aria-label="Riwayat {{ $client->host }}"><i class="fa fa-history"></i></a>
    <button type="button" class="btn btn-sm btn-light border" title="{{ $client->is_active ? 'Blokir' : 'Aktifkan' }}" aria-label="{{ $client->is_active ? 'Blokir' : 'Aktifkan' }} {{ $client->host }}"
        data-cloud-aksi="{{ route('template-cloud-host.clients.toggle', $client->id) }}" data-judul="{{ $client->is_active ? 'Blokir' : 'Aktifkan' }} {{ $client->host }}?"
        data-teks="{{ $client->is_active ? 'Klien tidak bisa membuka toko, membeli, atau mengunduh sampai diaktifkan lagi.' : 'Klien bisa memakai toko lagi.' }}"><i class="fa {{ $client->is_active ? 'fa-ban' : 'fa-check' }}"></i></button>
    <button type="button" class="btn btn-sm btn-outline-danger" title="Hapus" aria-label="Hapus {{ $client->host }}" data-metode="DELETE"
        data-cloud-aksi="{{ route('template-cloud-host.clients.destroy', $client->id) }}" data-judul="Hapus {{ $client->host }}?" data-teks="Riwayat klien ini ikut terhapus. Klien akan terdaftar lagi dengan API key baru saat membuka toko."><i class="fa fa-trash"></i></button>
</div>
