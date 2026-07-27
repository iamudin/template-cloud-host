@extends('cms::backend.layout.app')

@section('title', 'Kelola Template Cloud')

@section('content')
    <div class="container-fluid">
        <div class="row">
            <div class="col-md-12">

                @if(session('success'))
                    <div class="alert alert-success">{{ session('success') }}</div>
                @endif
                @if(session('danger'))
                    <div class="alert alert-danger">{{ session('danger') }}</div>
                @endif
                @if ($errors->any())
                    <div class="alert alert-danger">
                        <ul class="mb-0">
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                <div class="card">
                    <div class="card-header d-flex justify-content-between align-items-center">
                        <h5 class="card-title mb-0">Daftar Template Cloud</h5>
                        <button type="button" class="btn btn-primary btn-sm" data-toggle="modal"
                            data-target="#uploadTemplateModal">
                            <i class="fa fa-upload"></i> Upload Template Baru
                        </button>
                    </div>
                    <div class="card-body">
                        <div class="table-responsive">
                            <table class="table table-bordered table-striped">
                                <thead>
                                    <tr>
                                        <th width="50">No</th>
                                        <th>Thumbnail</th>
                                        <th>Nama Template</th>
                                        <th>Jenis</th>
                                        <th>Slug</th>
                                        <th>Kategori</th>
                                        <th>Harga</th>
                                        <th>Penjualan</th>
                                        <th>Status</th>
                                        <th width="150">Aksi</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @forelse($templates as $key => $template)
                                        <tr>
                                            <td>{{ $key + 1 }}</td>
                                            <td>
                                                <img src="{{ $template->thumbnail_url }}" alt="{{ $template->name }}"
                                                    style="height: 60px; object-fit: cover;">
                                            </td>
                                            <td>
                                                <strong>{{ $template->name }}</strong><br>
                                                <small class="text-muted">v{{ $template->version ?? '1.0' }} |
                                                    {{ $template->author ?? 'Unknown' }}</small>
                                            </td>
                                            <td>
                                                @if($template->is_premium)
                                                    <span class="badge badge-warning">Premium</span>
                                                @else
                                                    <span class="badge badge-success">Free</span>
                                                @endif
                                            </td>
                                            <td>
                                                <code>{{ $template->slug }}</code>
                                            </td>
                                            <td>
                                                @if($template->category)
                                                    <span class="badge badge-info">{{ $template->category }}</span>
                                                @else
                                                    -
                                                @endif
                                            </td>
                                            <td>
                                                @if($template->is_premium)
                                                    @if($template->discount_price > 0)
                                                        <del class="text-danger small">Rp {{ number_format($template->price, 0, ',', '.') }}</del><br>
                                                        <span class="text-success font-weight-bold">Rp {{ number_format($template->discount_price, 0, ',', '.') }}</span>
                                                    @else
                                                        Rp {{ number_format($template->price, 0, ',', '.') }}
                                                    @endif
                                                @else
                                                    -
                                                @endif
                                            </td>
                                            <td>
                                                <strong>{{ $template->paid_purchases_count ?? 0 }}</strong> terjual
                                                @if($template->is_premium)
                                                    <br><small class="text-success">Rp
                                                        {{ number_format($template->total_revenue ?? 0, 0, ',', '.') }}</small>
                                                @endif
                                            </td>
                                            <td>
                                                <form action="{{ route('template-cloud-host.toggle', $template->id) }}"
                                                    method="POST">
                                                    @csrf
                                                    <button type="submit"
                                                        class="btn btn-sm {{ $template->is_active ? 'btn-success' : 'btn-secondary' }}">
                                                        {{ $template->is_active ? 'Aktif' : 'Non-Aktif' }}
                                                    </button>
                                                </form>
                                            </td>
                                            <td>
                                                <form action="{{ route('template-cloud-host.destroy', $template->id) }}"
                                                    method="POST" onsubmit="return confirm('Yakin hapus template ini?')"
                                                    class="btn-group">
                                                    @csrf
                                                    @method('DELETE')
                                                    <a href="{{ route('template-cloud-host.history', $template->id) }}"
                                                        class="btn btn-sm btn-primary" title="Lihat History Pembelian"><i
                                                            class="fa fa-history"></i></a>
                                                    <a href="{{ $template->zip_url }}" class="btn btn-sm btn-info"
                                                        target="_blank" title="Download ZIP"><i class="fa fa-download"></i></a>
                                                    <a href="{{ route('template-cloud-host.edit', $template->id) }}"
                                                        class="btn btn-sm btn-warning" title="Edit Template"><i
                                                            class="fa fa-edit"></i></a>
                                                    <button type="submit" class="btn btn-sm btn-danger"><i
                                                            class="fa fa-trash"></i></button>
                                                </form>
                                            </td>
                                        </tr>
                                    @empty
                                        <tr>
                                            <td colspan="5" class="text-center">Belum ada template.</td>
                                        </tr>
                                    @endforelse
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Modal Upload Template -->
    <div class="modal fade" id="uploadTemplateModal" tabindex="-1" role="dialog" aria-labelledby="uploadTemplateModalLabel"
        aria-hidden="true">
        <div class="modal-dialog modal-lg" role=" document">
            <div class="modal-content modal-lg">
                <form action="{{ route('template-cloud-host.store') }}" method="POST" enctype="multipart/form-data">
                    @csrf
                    <div class="modal-header">
                        <h5 class="modal-title" id="uploadTemplateModalLabel">Upload Template Cloud Baru</h5>
                        <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                            <span aria-hidden="true">&times;</span>
                        </button>
                    </div>
                    <div class="modal-body" style="overflow:auto">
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
                                <input type="text" name="category" id="category" class="form-control"
                                    placeholder="Contoh: Sekolah, Desa, Profil Perusahaan, dll">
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
                                        onchange="document.getElementById('price_container').style.display = this.checked ? 'block' : 'none'">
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
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-dismiss="modal">Batal</button>
                        <button type="submit" class="btn btn-primary"><i class="fa fa-save"></i> Simpan & Upload</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
@endsection