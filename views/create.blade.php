@extends('cms::backend.layout.app')

@section('title', 'Upload Template Cloud Baru')

@section('content')
<div class="container-fluid">
    <div class="row">
        <div class="col-md-12">
            <div class="card">
                <div class="card-header">
                    <h5 class="card-title mb-0">Upload Template Cloud Baru</h5>
                </div>
                <div class="card-body">
                    <form action="{{ route('template-cloud-host.store') }}" method="POST" enctype="multipart/form-data">
                        @csrf
                        <div class="row">
                            <div class="col-md-4 form-group">
                                <label for="name">Nama Produk <span class="text-danger">*</span></label>
                                <input type="text" name="name" id="name" class="form-control" required
                                    placeholder="Contoh: Sekolah Keren">
                            </div>
                            <div class="col-md-4 form-group">
                                <label for="type">Tipe <span class="text-danger">*</span></label>
                                <select name="type" id="type" class="form-control" required>
                                    <option value="template">Template</option>
                                    <option value="plugin">Plugin</option>
                                </select>
                            </div>
                            <div class="col-md-4 form-group">
                                <label for="version">Versi</label>
                                <input type="text" name="version" id="version" class="form-control" placeholder="1.0.0">
                            </div>
                        </div>
                        <div class="row">
                            <div class="col-md-6 form-group">
                                <label for="slug">Slug Folder Template <span class="text-danger">*</span></label>
                                <input type="text" name="slug" id="slug" class="form-control" required
                                    placeholder="Contoh: sekolah-keren (Harus sesuai nama folder dalam ZIP)">
                            </div>
                            <div class="col-md-6 form-group">
                                <label for="category">Kategori</label>
                                <select name="category" id="category" class="form-control">
                                    <option value="">-- Pilih Kategori --</option>
                                    <option value="Sekolah">Sekolah</option>
                                    <option value="Desa">Desa</option>
                                    <option value="Kecamatan">Kecamatan</option>
                                    <option value="Instansi">Instansi</option>
                                    <option value="Blog">Blog</option>
                                    <option value="Masjid">Masjid</option>
                                    <option value="Puskesmas">Puskesmas</option>
                                    <option value="Rumah Sakit">Rumah Sakit</option>
                                </select>
                            </div>
                        </div>

                        <div class="form-group">
                            <label for="description">Deskripsi Singkat</label>
                            <textarea name="description" id="description" class="form-control" rows="2"></textarea>
                        </div>
                        <div class="row">
                            <div class="col-md-6 form-group">
                                <label for="author">Author</label>
                                <input type="text" name="author" id="author" class="form-control"
                                    placeholder="Nama Pembuat">
                            </div>
                            <div class="col-md-6 form-group">
                                <label for="is_premium">Jenis Template</label>
                                <div class="custom-control custom-switch mt-2">
                                    <input type="checkbox" class="custom-control-input" id="is_premium" name="is_premium"
                                        value="1"
                                        onchange="document.getElementById('price_container').style.display = this.checked ? 'flex' : 'none'">
                                    <label class="custom-control-label" for="is_premium">Premium (Berbayar)</label>
                                </div>
                            </div>
                        </div>
                        <div class="row" id="price_container" style="display: none;">
                            <div class="col-md-6 form-group">
                                <label for="price">Harga Asli (Rp) <span class="text-danger">*</span></label>
                                <input type="number" name="price" id="price" class="form-control" placeholder="Misal: 150000" min="0">
                            </div>
                            <div class="col-md-6 form-group">
                                <label for="discount_price">Harga Diskon (Rp)</label>
                                <input type="number" name="discount_price" id="discount_price" class="form-control" placeholder="Misal: 99000 (Opsional)" min="0">
                            </div>
                        </div>
                        <div class="form-group">
                            <label for="demo_url">Link Demo (Opsional)</label>
                            <input type="url" name="demo_url" id="demo_url" class="form-control"
                                placeholder="Misal: https://demo.leazycms.com/company">
                        </div>
                        <div class="row">
                            <div class="col-md-6 form-group">
                                <label for="thumbnail">Thumbnail (Utama)</label>
                                <input type="file" name="thumbnail" id="thumbnail" class="form-control" accept="image/*">
                                <small class="text-muted">Rasio 4:3</small>
                            </div>
                            <div class="col-md-6 form-group">
                                <label for="screenshots">Screenshots Tambahan</label>
                                <input type="file" name="screenshots[]" id="screenshots" class="form-control"
                                    accept="image/*" multiple>
                                <small class="text-muted">Bisa pilih lebih dari satu foto</small>
                            </div>
                        </div>
                        <div class="form-group">
                            <label for="zip_file">File ZIP Template <span class="text-danger">*</span></label>
                            <input type="file" name="zip_file" id="zip_file" class="form-control" required accept=".zip">
                            <small class="text-muted">Pastikan struktur zip sesuai dengan standar LeazyCMS.</small>
                        </div>
                        
                        <div class="form-group text-right mt-4">
                            <a href="{{ route('template-cloud-host.index') }}" class="btn btn-secondary">Batal</a>
                            <button type="submit" class="btn btn-primary"><i class="fa fa-save"></i> Simpan & Upload</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
