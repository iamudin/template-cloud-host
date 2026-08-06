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
                        <a href="{{ route('template-cloud-host.create') }}" class="btn btn-primary btn-sm">
                            <i class="fa fa-upload"></i> Upload Template Baru
                        </a>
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

@endsection