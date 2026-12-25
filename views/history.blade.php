@extends('cms::backend.layout.app', ['title' => 'Riwayat Cloud'])

@php
    $isInstall = $kind === 'pemasangan';
    $filterTetap = array_filter(['produk' => request('produk'), 'klien' => $client?->id]);
@endphp

@section('cloud-action')
    <div class="btn-group" role="group" aria-label="Jenis riwayat">
        <a wire:navigate href="{{ route('template-cloud-host.activity', ['jenis' => 'pembelian'] + $filterTetap) }}" class="btn {{ $isInstall ? 'btn-light border' : 'btn-primary' }}" @if(!$isInstall) aria-current="page" @endif><i class="fa fa-shopping-cart"></i> Pembelian</a>
        <a wire:navigate href="{{ route('template-cloud-host.activity', ['jenis' => 'pemasangan'] + $filterTetap) }}" class="btn {{ $isInstall ? 'btn-primary' : 'btn-light border' }}" @if($isInstall) aria-current="page" @endif><i class="fa fa-download"></i> Pemasangan</a>
    </div>
@endsection

@section('content')
<div class="cloud">
    @include('template-cloud-host::partials.head', ['active' => 'riwayat', 'heading' => $isInstall ? 'Riwayat Pemasangan' : 'Riwayat Pembelian',
        'text' => $isInstall ? 'Dicatat setiap kali klien mengunduh berkas produk dari toko untuk dipasang.' : 'Semua tagihan yang dibuat klien untuk produk premium.'])

    @if($ready || !$isInstall)
        <div class="cloud-ringkas" data-cloud-ringkas aria-live="polite"></div>

        <div class="cloud-kotak">
            <div class="cloud-filter" data-cloud-filter>
                <input type="hidden" name="klien" value="{{ $client?->id }}">
                @include('template-cloud-host::partials.filter-select', ['label' => $isInstall ? 'Jenis pemasangan' : 'Status', 'name' => 'status', 'options' => $statuses])
                @include('template-cloud-host::partials.filter-select', ['label' => 'Produk', 'name' => 'produk', 'options' => $products->pluck('name', 'id')])
                @include('template-cloud-host::partials.filter-select', ['label' => 'Tipe produk', 'name' => 'tipe', 'options' => ['template' => 'Template', 'plugin' => 'Plugin']])
                @include('template-cloud-host::partials.filter-dates', ['from' => 'Dari tanggal', 'to' => 'Sampai tanggal'])
                <button type="button" class="btn btn-light border" data-cloud-reset>Hapus filter</button>
            </div>
            @if($client)
                <div class="cloud-chip">Klien: {{ $client->host }} <button type="button" data-cloud-lepas="klien" aria-label="Tampilkan semua klien">&times;</button></div>
            @endif
            <table class="table table-hover" data-cloud-tabel>
                <thead><tr>
                    @foreach($isInstall ? ['Tanggal', 'Klien', 'Produk', 'Versi', 'Jenis', 'IP'] : ['Tanggal', 'Klien', 'Produk', 'Tagihan', 'Jumlah', 'Status'] as $judul)<th>{{ $judul }}</th>@endforeach
                </tr></thead>
            </table>
        </div>
    @endif
</div>
@include('template-cloud-host::partials.table-script', [
    'url' => route('template-cloud-host.activity.data'),
    'fixed' => ['jenis' => $kind],
    'order' => [0, 'desc'],
    'columns' => $isInstall
        ? [['tanggal', true, false], ['klien', false, true], ['produk', false, true], ['versi', false, false], ['jenis', false, false], ['ip', false, true]]
        : [['tanggal', true, false], ['klien', false, true], ['produk', false, true], ['tagihan', false, true], ['jumlah', true, false], ['status', false, false]],
])
@endsection
