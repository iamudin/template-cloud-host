@extends('cms::backend.layout.app', ['title' => $template->exists ? 'Edit Produk' : 'Tambah Produk'])

@php
    $kirim = session()->hasOldInput();
    $kategori = \Leazycms\Web\Support\SiteCategory::split(is_array(old('category')) ? implode(',', old('category')) : $template->category);
    $premium = $kirim ? (bool) old('is_premium') : (bool) $template->is_premium;
    $aktif = $kirim ? (bool) old('is_active') : (bool) $template->is_active;
    // Berkas yang sudah dipilih dari Media Manager tidak hilang saat ada isian yang salah
    $lama = fn ($nama) => is_string(old($nama)) ? old($nama) : null;
    $gambar = $lama('thumbnail') ?? $template->thumbnail;
    $zip = $lama('zip_file') ?? $template->zip_file;
    $daftarFoto = $kirim
        ? array_filter(array_merge((array) old('screenshots', []), (array) old('new_screenshots', [])), 'is_string')
        : ($template->screenshots ?: []);
    $alamat = fn ($path) => preg_match('#^https?://#i', $path) ? $path : asset(ltrim($path, '/'));
@endphp

@push('styles')
<style>
    .cloud-form { display: grid; grid-template-columns: minmax(0, 1fr) 340px; gap: 16px; align-items: start; }
    .cloud-form h2 { font-size: 1.05rem; font-weight: 700; margin: 0 0 14px; }
    .cloud-form label { font-weight: 600; margin-bottom: 4px; }
    .cloud-form .custom-control-label { font-weight: 400; }
    .cloud-dua { display: grid; grid-template-columns: repeat(auto-fit, minmax(210px, 1fr)); gap: 0 16px; }
    .cloud-foto { display: flex; flex-wrap: wrap; gap: 10px; margin-bottom: 10px; }
    .cloud-foto figure { position: relative; margin: 0; width: 120px; height: 80px; border-radius: 8px; overflow: hidden; border: 1px solid #e2e8f0; background: #f1f5f9; }
    .cloud-foto img { width: 100%; height: 100%; object-fit: cover; object-position: top; }
    .cloud-foto button { position: absolute; top: 4px; right: 4px; width: 26px; height: 26px; border: 0; border-radius: 50%; background: rgba(15, 23, 42, .75); color: #fff; line-height: 1; }
    .cloud-utama { width: 100%; aspect-ratio: 16 / 10; object-fit: cover; object-position: top; border-radius: 8px; border: 1px solid #e2e8f0; margin-bottom: 10px; }
    .cloud-simpan { display: flex; gap: 8px; }
    .cloud-simpan .btn-primary { flex: 1; }
    @media (max-width: 991px) { .cloud-form { grid-template-columns: minmax(0, 1fr); } }
</style>
@endpush

@section('cloud-action')
    <a wire:navigate href="{{ route('template-cloud-host.index') }}" class="btn btn-light border"><i class="fa fa-arrow-left"></i> Kembali</a>
@endsection

@section('content')
<div class="cloud">
    @include('template-cloud-host::partials.head', ['active' => 'produk', 'heading' => $template->exists ? 'Edit ' . $template->name : 'Tambah Produk', 'text' => 'Isian ini tampil di Toko Template dan Toko Plugin milik klien.'])

    @if($errors->any())
        <div class="alert alert-danger" role="alert">
            <strong>Produk belum tersimpan.</strong>
            <ul class="mb-0 pl-3">@foreach($errors->all() as $error)<li>{{ $error }}</li>@endforeach</ul>
        </div>
    @endif

    <form action="{{ $template->exists ? route('template-cloud-host.update', $template->id) : route('template-cloud-host.store') }}" method="POST" enctype="multipart/form-data" class="cloud-form" data-cloud-form>
        @csrf
        <div>
            <section class="cloud-kotak">
                <h2>Informasi produk</h2>
                <div class="cloud-dua">
                    <div class="form-group">
                        <label for="name">Nama produk <span class="text-danger">*</span></label>
                        <input type="text" name="name" id="name" class="form-control @error('name') is-invalid @enderror" required maxlength="255" value="{{ old('name', $template->name) }}" placeholder="Contoh: Sekolah Keren">
                    </div>
                    <div class="form-group">
                        <label for="slug">Slug folder <span class="text-danger">*</span></label>
                        <input type="text" name="slug" id="slug" class="form-control @error('slug') is-invalid @enderror" required maxlength="255" value="{{ old('slug', $template->slug) }}" placeholder="sekolah-keren" @if(!$template->exists) data-cloud-slug @endif>
                        <small class="text-muted">Harus sama dengan nama folder di dalam ZIP.</small>
                    </div>
                    <div class="form-group">
                        <label for="type">Tipe <span class="text-danger">*</span></label>
                        <select name="type" id="type" class="form-control" required>
                            @foreach(['template' => 'Template', 'plugin' => 'Plugin'] as $nilai => $label)
                                <option value="{{ $nilai }}" {{ old('type', $template->type) === $nilai ? 'selected' : '' }}>{{ $label }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="form-group">
                        <label for="version">Versi</label>
                        <input type="text" name="version" id="version" class="form-control" maxlength="50" value="{{ old('version', $template->version) }}" placeholder="v1.0.0">
                        <small class="text-muted">Naikkan setiap kali ZIP diganti.</small>
                    </div>
                    @foreach([['category', 'Kategori', '-- Pilih kategori --'], ['category_2', 'Kategori kedua (opsional)', '-- Tidak ada --']] as $i => [$id, $label, $kosong])
                        <div class="form-group">
                            <label for="{{ $id }}">{{ $label }}</label>
                            <select name="category[]" id="{{ $id }}" class="form-control">
                                <option value="">{{ $kosong }}</option>
                                @foreach(\Leazycms\Web\Support\SiteCategory::options($kategori) as $nama => $contoh)
                                    <option value="{{ $nama }}" {{ ($kategori[$i] ?? '') === $nama ? 'selected' : '' }}>{{ $nama }}{{ $contoh ? ' (' . $contoh . ')' : '' }}</option>
                                @endforeach
                            </select>
                        </div>
                    @endforeach
                    <div class="form-group">
                        <label for="author">Pembuat</label>
                        <input type="text" name="author" id="author" class="form-control" maxlength="255" value="{{ old('author', $template->author) }}">
                    </div>
                    <div class="form-group">
                        <label for="demo_url">Link demo</label>
                        <input type="url" name="demo_url" id="demo_url" class="form-control @error('demo_url') is-invalid @enderror" maxlength="255" value="{{ old('demo_url', $template->demo_url) }}" placeholder="https://">
                    </div>
                </div>
                <div class="form-group mb-0">
                    <label for="description">Deskripsi</label>
                    <textarea name="description" id="description" class="form-control" rows="4" maxlength="5000">{{ old('description', $template->description) }}</textarea>
                </div>
            </section>

            <section class="cloud-kotak">
                <h2>Berkas ZIP <span class="text-danger">*</span></h2>
                @if($zip)
                    <p class="mb-2"><i class="fa fa-file-archive-o text-warning"></i> <a href="{{ $alamat($zip) }}" target="_blank" rel="noopener">{{ basename($zip) }}</a></p>
                @endif
                <div class="media-input-wrapper">
                    @if($lama('zip_file'))<input type="hidden" name="zip_file" value="{{ $lama('zip_file') }}">@endif
                    <input type="file" name="zip_file" accept=".zip" aria-label="Berkas ZIP">
                </div>
                <small class="text-muted">{{ $zip ? 'Pilih berkas lain hanya jika ingin menggantinya.' : 'Isi ZIP harus satu folder dengan nama sesuai slug.' }}</small>
            </section>

            <section class="cloud-kotak">
                <h2>Screenshot</h2>
                <input type="hidden" name="screenshots_sent" value="1">
                <div class="cloud-foto">
                    @foreach($daftarFoto as $foto)
                        <figure>
                            <img src="{{ $alamat($foto) }}" alt="Screenshot {{ $loop->iteration }}">
                            <input type="hidden" name="screenshots[]" value="{{ $foto }}">
                            <button type="button" data-cloud-buang aria-label="Hapus screenshot {{ $loop->iteration }}">&times;</button>
                        </figure>
                    @endforeach
                </div>
                <div class="media-input-wrapper">
                    <input type="file" name="new_screenshots[]" accept=".jpg,.jpeg,.png,.webp,.gif" multiple aria-label="Tambah screenshot">
                </div>
                <small class="text-muted">Bisa memilih beberapa gambar sekaligus. Gambar baru ditambahkan di belakang yang sudah ada.</small>
            </section>
        </div>

        <aside>
            <section class="cloud-kotak">
                <h2>Harga</h2>
                <div class="custom-control custom-switch mb-3">
                    <input type="checkbox" class="custom-control-input" id="is_premium" name="is_premium" value="1" {{ $premium ? 'checked' : '' }}>
                    <label class="custom-control-label" for="is_premium">Premium (berbayar)</label>
                </div>
                <div data-cloud-harga @if(!$premium) hidden @endif>
                    <div class="form-group">
                        <label for="price">Harga asli (Rp) <span class="text-danger">*</span></label>
                        <input type="number" name="price" id="price" class="form-control @error('price') is-invalid @enderror" min="1000" value="{{ old('price', $template->price ?: '') }}" placeholder="150000">
                    </div>
                    <div class="form-group mb-0">
                        <label for="discount_price">Harga diskon (Rp)</label>
                        <input type="number" name="discount_price" id="discount_price" class="form-control @error('discount_price') is-invalid @enderror" min="0" value="{{ old('discount_price', $template->discount_price ?: '') }}" placeholder="Kosongkan jika tidak ada">
                    </div>
                </div>
            </section>

            <section class="cloud-kotak">
                <h2>Gambar utama</h2>
                @if($gambar)<img src="{{ $alamat($gambar) }}" alt="Gambar utama saat ini" class="cloud-utama">@endif
                <div class="media-input-wrapper">
                    @if($lama('thumbnail'))<input type="hidden" name="thumbnail" value="{{ $lama('thumbnail') }}">@endif
                    <input type="file" name="thumbnail" accept=".jpg,.jpeg,.png,.webp,.gif" aria-label="Gambar utama">
                </div>
                <small class="text-muted">Tampil di kartu toko dengan rasio 16:10.</small>
            </section>

            <section class="cloud-kotak">
                <input type="hidden" name="is_active" value="0">
                <div class="custom-control custom-switch mb-3">
                    <input type="checkbox" class="custom-control-input" id="is_active" name="is_active" value="1" {{ $aktif ? 'checked' : '' }}>
                    <label class="custom-control-label" for="is_active">Tampilkan di toko</label>
                </div>
                <div class="cloud-simpan">
                    <button type="submit" class="btn btn-primary"><i class="fa fa-save"></i> {{ $template->exists ? 'Simpan perubahan' : 'Simpan produk' }}</button>
                    <a wire:navigate href="{{ route('template-cloud-host.index') }}" class="btn btn-light border">Batal</a>
                </div>
            </section>
        </aside>
    </form>
</div>

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function () {
    var form = document.querySelector('[data-cloud-form]');
    if (!form || form.dataset.siap) return;
    form.dataset.siap = '1';

    var premium = form.querySelector('#is_premium');
    var harga = form.querySelector('[data-cloud-harga]');
    function aturHarga() {
        harga.hidden = !premium.checked;
        harga.querySelectorAll('input').forEach(function (i) { i.disabled = !premium.checked; });
        form.querySelector('#price').required = premium.checked;
    }
    premium.addEventListener('change', aturHarga);
    aturHarga();

    // Slug mengikuti nama sampai diisi sendiri
    var slug = form.querySelector('[data-cloud-slug]');
    if (slug) {
        var sendiri = slug.value !== '';
        slug.addEventListener('input', function () { sendiri = slug.value !== ''; });
        form.querySelector('#name').addEventListener('input', function () {
            if (!sendiri) slug.value = this.value.toLowerCase().normalize('NFD').replace(/[\u0300-\u036f]/g, '').replace(/[^a-z0-9]+/g, '-').replace(/^-+|-+$/g, '');
        });
    }

    form.addEventListener('click', function (e) {
        var buang = e.target.closest('[data-cloud-buang]');
        if (buang) buang.closest('figure').remove();
    });
    form.addEventListener('submit', function () {
        var tombol = form.querySelector('[type=submit]');
        setTimeout(function () { tombol.disabled = true; tombol.textContent = 'Menyimpan...'; }, 0);
    });
});
</script>
@endpush
@endsection
