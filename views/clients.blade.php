@extends('cms::backend.layout.app')

@section('title', 'Klien CMS')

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

            <div class="card">
                <div class="card-header d-flex justify-content-between align-items-center">
                    <h5 class="card-title mb-0">Daftar Klien CMS Terdaftar</h5>
                </div>
                <div class="card-body">
                    <div class="table-responsive">
                        <table class="table table-bordered table-striped">
                            <thead>
                                <tr>
                                    <th width="50">No</th>
                                    <th>Domain Klien</th>
                                    <th>API Key</th>
                                    <th>Tanggal Daftar</th>
                                    <th>Info Lingkungan</th>
                                    <th>Status</th>
                                    <th width="150">Aksi</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($clients as $key => $client)
                                <tr>
                                    <td>{{ $key + 1 }}</td>
                                    <td><strong>{{ $client->domain }}</strong></td>
                                    <td><code class="text-secondary">{{ $client->api_key }}</code></td>
                                    <td>{{ $client->created_at->format('d M Y H:i') }}</td>
                                    <td>
                                        <small>
                                            <strong>IP:</strong> {{ $client->server_ip ?? '-' }}<br>
                                            <strong>OS:</strong> {{ $client->os ?? '-' }} (PHP {{ $client->php_version ?? '-' }})
                                        </small>
                                    </td>
                                    <td>
                                        <form action="{{ route('template-cloud-host.clients.toggle', $client->id) }}" method="POST">
                                            @csrf
                                            <button type="submit" class="btn btn-sm {{ $client->is_active ? 'btn-success' : 'btn-secondary' }}">
                                                {{ $client->is_active ? 'Aktif' : 'Diblokir' }}
                                            </button>
                                        </form>
                                    </td>
                                    <td>
                                        <form action="{{ route('template-cloud-host.clients.destroy', $client->id) }}" method="POST" onsubmit="return confirm('Yakin menghapus klien ini?')">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="btn btn-sm btn-danger"><i class="fa fa-trash"></i> Hapus</button>
                                        </form>
                                    </td>
                                </tr>
                                @empty
                                <tr>
                                    <td colspan="7" class="text-center">Belum ada klien CMS terdaftar.</td>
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
