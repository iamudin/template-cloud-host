@extends('cms::backend.layout.app', ['title' => 'Edit Template Cloud'])

@section('content')
<div class="row">
    <div class="col-md-12">
        <div class="card shadow-sm">
            <div class="card-header bg-white">
                <h4 class="card-title mb-0">Edit Template: {{ $template->name }}</h4>
            </div>
            <div class="card-body">
                <form action="{{ route('template-cloud-host.update', $template->id) }}" method="POST" enctype="multipart/form-data">
                    @csrf
                    <div class="row">
                        <div class="col-md-4 form-group">
                            <label for="name">Nama Produk <span class="text-danger">*</span></label>
                            <input type="text" name="name" id="name" class="form-control" required value="{{ old('name', $template->name) }}">
                        </div>
                        <div class="col-md-4 form-group">
                            <label for="type">Tipe <span class="text-danger">*</span></label>
                            <select name="type" id="type" class="form-control" required>
                                <option value="template" {{ old('type', $template->type) === 'template' ? 'selected' : '' }}>Template</option>
                                <option value="plugin" {{ old('type', $template->type) === 'plugin' ? 'selected' : '' }}>Plugin</option>
                            </select>
                        </div>
                        <div class="col-md-4 form-group">
                            <label for="version">Versi</label>
                            <input type="text" name="version" id="version" class="form-control" value="{{ old('version', $template->version) }}">
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-md-6 form-group">
                            <label for="slug">Slug Folder Template <span class="text-danger">*</span></label>
                            <input type="text" name="slug" id="slug" class="form-control" value="{{ old('slug', $template->slug) }}" required placeholder="Contoh: sekolah-keren">
                        </div>
                        <div class="col-md-6 form-group">
                            <label for="category">Kategori</label>
                            <select name="category" id="category" class="form-control">
                                <option value="">-- Pilih Kategori --</option>
                                @foreach(['Sekolah', 'Desa', 'Kecamatan', 'Instansi', 'Blog', 'Masjid', 'Puskesmas', 'Rumah Sakit'] as $cat)
                                    <option value="{{ $cat }}" {{ old('category', $template->category) == $cat ? 'selected' : '' }}>{{ $cat }}</option>
                                @endforeach
                            </select>
                        </div>
                    </div>
                    <div class="form-group">
                        <label for="description">Deskripsi Singkat</label>
                        <textarea name="description" id="description" class="form-control" rows="3">{{ old('description', $template->description) }}</textarea>
                    </div>
                    <div class="row">
                        <div class="col-md-6 form-group">
                            <label for="author">Author</label>
                            <input type="text" name="author" id="author" class="form-control" value="{{ old('author', $template->author) }}">
                        </div>
                        <div class="col-md-6 form-group">
                            <label for="is_premium">Jenis Template</label>
                            <div class="custom-control custom-switch mt-2">
                                <input type="checkbox" class="custom-control-input" id="is_premium" name="is_premium" value="1" {{ old('is_premium', $template->is_premium) ? 'checked' : '' }} onchange="document.getElementById('price_container').style.display = this.checked ? 'block' : 'none'">
                                <label class="custom-control-label" for="is_premium">Premium (Berbayar)</label>
                            </div>
                        </div>
                    </div>
                    <div class="row" id="price_container" style="display: {{ old('is_premium', $template->is_premium) ? 'flex' : 'none' }};">
                        <div class="col-md-6 form-group">
                            <label for="price">Harga Asli (Rp) <span class="text-danger">*</span></label>
                            <input type="number" name="price" id="price" class="form-control" value="{{ old('price', $template->price) }}" min="0">
                        </div>
                        <div class="col-md-6 form-group">
                            <label for="discount_price">Harga Diskon (Rp)</label>
                            <input type="number" name="discount_price" id="discount_price" class="form-control" value="{{ old('discount_price', $template->discount_price) }}" placeholder="Misal: 99000 (Opsional)" min="0">
                        </div>
                    </div>
                    <div class="form-group">
                        <label for="demo_url">Link Demo (Opsional)</label>
                        <input type="url" name="demo_url" id="demo_url" class="form-control" value="{{ old('demo_url', $template->demo_url) }}">
                    </div>

                    <div class="row">
                        <div class="col-md-6 form-group">
                            <label for="thumbnail">Ganti Thumbnail</label>
                            <input type="file" name="thumbnail" id="thumbnail" class="form-control" accept="image/*">
                            @if($template->thumbnail_url && $template->thumbnail_url !== 'https://via.placeholder.com/300x200?text=No+Image')
                                <div class="mt-2">
                                    <img src="{{ $template->thumbnail_url }}" alt="Thumbnail" class="img-thumbnail" style="max-height: 100px;">
                                </div>
                            @endif
                            <small class="text-muted">Biarkan kosong jika tidak ingin mengubah thumbnail.</small>
                        </div>
                        <div class="col-md-6 form-group">
                            <label for="screenshots">Tambah/Ganti Screenshots (Pilih banyak)</label>
                            <input type="file" name="screenshots[]" id="screenshots" class="form-control" accept="image/*" multiple>
                            <small class="text-muted d-block mb-2">Mengupload screenshot baru akan menimpa screenshot lama.</small>
                            @if(count($template->screenshots_urls) > 0)
                                <div class="d-flex flex-wrap gap-2">
                                    @foreach($template->screenshots_urls as $screenshot)
                                        <img src="{{ $screenshot }}" alt="Screenshot" class="img-thumbnail mr-1 mb-1" style="max-height: 60px;">
                                    @endforeach
                                </div>
                            @endif
                        </div>
                    </div>

                    <hr>
                    <div class="form-group">
                        <label for="zip_file">Ganti File ZIP Template</label>
                        <input type="file" name="zip_file" id="zip_file" class="form-control" accept=".zip">
                        <small class="text-muted">Biarkan kosong jika tidak ingin mengubah file template yang lama.</small>
                    </div>

                    <div class="form-group text-right">
                        <a href="{{ route('template-cloud-host.index') }}" class="btn btn-secondary">Batal</a>
                        <button type="submit" class="btn btn-primary"><i class="fa fa-save"></i> Simpan Perubahan</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection
