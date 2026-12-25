@extends('cms::backend.layout.app', ['title' => 'Produk Cloud'])

@section('cloud-action')
    <a wire:navigate href="{{ route('template-cloud-host.create') }}" class="btn btn-primary"><i class="fa fa-plus"></i> Tambah produk</a>
@endsection

@section('content')
<div class="cloud">
    @include('template-cloud-host::partials.head', ['active' => 'produk', 'heading' => 'Produk Cloud', 'text' => 'Template dan plugin yang ditawarkan ke semua klien CMS.'])

    <div class="cloud-kotak">
        <div class="cloud-filter" data-cloud-filter>
            @include('template-cloud-host::partials.filter-select', ['label' => 'Tipe', 'name' => 'tipe', 'options' => ['template' => 'Template', 'plugin' => 'Plugin']])
            @include('template-cloud-host::partials.filter-select', ['label' => 'Kategori', 'name' => 'kategori', 'options' => $categories->combine($categories)])
            @include('template-cloud-host::partials.filter-select', ['label' => 'Harga', 'name' => 'harga', 'options' => ['gratis' => 'Gratis', 'premium' => 'Premium']])
            @include('template-cloud-host::partials.filter-select', ['label' => 'Status', 'name' => 'status', 'options' => ['aktif' => 'Aktif', 'nonaktif' => 'Nonaktif']])
            <button type="button" class="btn btn-light border" data-cloud-reset>Hapus filter</button>
        </div>
        <table class="table table-hover" data-cloud-tabel>
            <thead><tr><th>Produk</th><th>Kategori</th><th>Harga</th><th>Penjualan</th><th>Pemasangan</th><th>Status</th><th>Aksi</th></tr></thead>
        </table>
    </div>
</div>
@include('template-cloud-host::partials.table-script', [
    'url' => route('template-cloud-host.data'),
    'order' => [0, 'asc'],
    'columns' => [['produk', true, true], ['kategori', false, false], ['harga', true, false], ['penjualan', true, false], ['pemasangan', true, false], ['status', false, false], ['aksi', false, false]],
])
@endsection
