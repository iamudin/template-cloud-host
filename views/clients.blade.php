@extends('cms::backend.layout.app', ['title' => 'Klien CMS'])

@section('content')
<div class="cloud">
    @include('template-cloud-host::partials.head', ['active' => 'klien', 'heading' => 'Klien CMS', 'text' => 'Situs LeazyCMS yang terdaftar dan mengambil produk dari toko ini.'])

    <div class="cloud-ringkas" data-cloud-ringkas aria-live="polite"></div>

    <div class="cloud-kotak">
        <div class="cloud-filter" data-cloud-filter>
            @include('template-cloud-host::partials.filter-select', ['label' => 'Status', 'name' => 'status', 'options' => ['aktif' => 'Aktif', 'diblokir' => 'Diblokir']])
            @include('template-cloud-host::partials.filter-select', ['label' => 'Aktivitas', 'name' => 'aktivitas', 'options' => ['beli' => 'Pernah membeli', 'menunggu' => 'Belum menyelesaikan pembayaran'] + ($ready ? ['pasang' => 'Pernah memasang'] : []) + ['kosong' => 'Belum ada aktivitas']])
            @include('template-cloud-host::partials.filter-select', ['label' => 'Produk yang dimiliki', 'name' => 'produk', 'options' => $products->pluck('name', 'id')])
            @if($ready)
                @include('template-cloud-host::partials.filter-select', ['label' => 'Terakhir terhubung', 'name' => 'terhubung', 'options' => ['7' => '7 hari terakhir', '30' => '30 hari terakhir', 'lama' => 'Lebih dari 90 hari lalu', 'belum' => 'Belum tercatat']])
            @endif
            @if($ready)
                @include('template-cloud-host::partials.filter-select', ['label' => 'Kepemilikan domain', 'name' => 'verifikasi', 'options' => ['ya' => 'Terbukti', 'belum' => 'Belum terbukti']])
            @endif
            @include('template-cloud-host::partials.filter-select', ['label' => 'Domain', 'name' => 'lingkungan', 'options' => ['publik' => 'Publik', 'lokal' => 'Lokal (pengembangan)']])
            @include('template-cloud-host::partials.filter-select', ['label' => 'Versi PHP', 'name' => 'php', 'options' => $phpVersions->mapWithKeys(fn ($v) => [$v . '' => 'PHP ' . $v])])
            @include('template-cloud-host::partials.filter-select', ['label' => 'Sistem operasi', 'name' => 'os', 'options' => $systems->combine($systems)])
            @include('template-cloud-host::partials.filter-dates', ['from' => 'Terdaftar dari', 'to' => 'Terdaftar sampai'])
            <button type="button" class="btn btn-light border" data-cloud-reset>Hapus filter</button>
        </div>
        <table class="table table-hover" data-cloud-tabel>
            <thead><tr><th>Klien</th><th>Server</th><th>Terdaftar</th><th>Terakhir terhubung</th><th>Pembelian</th><th>Pemasangan</th><th>Status</th><th>Aksi</th></tr></thead>
        </table>
    </div>
</div>
@include('template-cloud-host::partials.table-script', [
    'url' => route('template-cloud-host.clients.data'),
    'order' => [2, 'desc'],
    'columns' => [['klien', true, true], ['server', false, false], ['terdaftar', true, false], ['terhubung', $ready, false], ['pembelian', true, false], ['pemasangan', $ready, false], ['status', false, false], ['aksi', false, false]],
])
@endsection
