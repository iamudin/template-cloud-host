@extends('cms::backend.layout.app')

@section('title', 'History Pembelian Template')

@section('content')
<div class="content-header">
    <div class="container-fluid">
        <div class="row mb-2">
            <div class="col-sm-6">
                <h1 class="m-0">History Pembelian</h1>
            </div>
            <div class="col-sm-6">
                <ol class="breadcrumb float-sm-right">
                    <li class="breadcrumb-item"><a href="{{ route('template-cloud-host.index') }}">Template Cloud</a></li>
                    <li class="breadcrumb-item active">History</li>
                </ol>
            </div>
        </div>
    </div>
</div>

<section class="content">
    <div class="container-fluid">
        <div class="card">
            <div class="card-header">
                <h3 class="card-title">Template: <strong>{{ $template->name }}</strong></h3>
                <div class="card-tools">
                    <a href="{{ route('template-cloud-host.index') }}" class="btn btn-sm btn-secondary"><i class="fa fa-arrow-left"></i> Kembali</a>
                </div>
            </div>
            <div class="card-body">
                <div class="row mb-4">
                    <div class="col-md-3">
                        <img src="{{ $template->thumbnail_url }}" alt="Thumbnail" class="img-fluid rounded border">
                    </div>
                    <div class="col-md-9">
                        <table class="table table-sm table-borderless">
                            <tr><th width="150">Harga</th><td>Rp {{ number_format($template->price, 0, ',', '.') }}</td></tr>
                            <tr><th>Total Penjualan</th><td>{{ $purchases->where('status', 'paid')->count() }}</td></tr>
                            <tr><th>Total Pendapatan</th><td>Rp {{ number_format($purchases->where('status', 'paid')->sum('amount'), 0, ',', '.') }}</td></tr>
                        </table>
                    </div>
                </div>

                <table class="table table-bordered table-striped">
                    <thead>
                        <tr>
                            <th>No</th>
                            <th>Klien (Domain)</th>
                            <th>Tanggal Transaksi</th>
                            <th>Metode Pembayaran</th>
                            <th>Status</th>
                            <th>Jumlah (Rp)</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($purchases as $key => $purchase)
                        <tr>
                            <td>{{ $key + 1 }}</td>
                            <td>{{ $purchase->client->domain ?? 'Unknown' }}</td>
                            <td>{{ $purchase->created_at->format('d M Y H:i') }}</td>
                            <td>{{ $purchase->payment_method ?? '-' }}</td>
                            <td>
                                @if($purchase->status == 'paid')
                                    <span class="badge badge-success">Paid</span>
                                @elseif($purchase->status == 'pending')
                                    <span class="badge badge-warning">Pending</span>
                                @else
                                    <span class="badge badge-danger">{{ ucfirst($purchase->status) }}</span>
                                @endif
                            </td>
                            <td>{{ number_format($purchase->amount, 0, ',', '.') }}</td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="6" class="text-center">Belum ada data transaksi untuk template ini.</td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</section>
@endsection
