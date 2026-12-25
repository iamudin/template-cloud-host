{{-- Kepala bersama halaman Cloud Host. Variabel: $active ('produk'|'klien'|'riwayat'), $heading, $text. Slot tombol: @section('cloud-action'). --}}
@push('styles')
<style>
    .cloud { --cl-garis: #e2e8f0; --cl-redup: #64748b; --cl-utama: var(--primary, #2563eb); }
    .cloud-kepala { display: flex; justify-content: space-between; align-items: flex-end; gap: 12px 20px; flex-wrap: wrap; margin-bottom: 16px; }
    .cloud-kepala h1 { font-size: 1.5rem; font-weight: 700; margin: 0 0 2px; color: #0f172a; }
    .cloud-kepala p { margin: 0; color: var(--cl-redup); font-size: .92rem; }
    .cloud-nav { display: flex; gap: 4px; overflow-x: auto; border-bottom: 1px solid #cbd5e1; margin-bottom: 18px; }
    .cloud-nav a { padding: 10px 14px; font-weight: 600; color: #475569; white-space: nowrap; border-bottom: 3px solid transparent; text-decoration: none; }
    .cloud-nav a:hover { color: #0f172a; }
    .cloud-nav a.aktif { color: var(--cl-utama); border-bottom-color: var(--cl-utama); }
    .cloud-kotak { background: #fff; border: 1px solid var(--cl-garis); border-radius: 12px; padding: 16px; margin-bottom: 16px; }
    .cloud-ringkas { display: grid; grid-template-columns: repeat(auto-fit, minmax(150px, 1fr)); gap: 12px; margin-bottom: 16px; }
    .cloud-ringkas div { background: #fff; border: 1px solid var(--cl-garis); border-radius: 12px; padding: 12px 16px; }
    .cloud-ringkas span { display: block; font-size: .82rem; color: var(--cl-redup); }
    .cloud-ringkas strong { font-size: 1.25rem; color: #0f172a; font-variant-numeric: tabular-nums; }
    .cloud-filter { display: grid; grid-template-columns: repeat(auto-fill, minmax(165px, 1fr)); gap: 10px 12px; align-items: end; margin-bottom: 14px; }
    .cloud-filter label { margin: 0; font-size: .8rem; font-weight: 600; color: #475569; }
    .cloud-filter .form-control { margin-top: 3px; height: 36px; font-size: .88rem; }
    .cloud-chip { display: inline-flex; align-items: center; gap: 8px; background: #eff6ff; color: #1e40af; border-radius: 999px; padding: 5px 12px; font-size: .88rem; margin-bottom: 12px; }
    .cloud-chip button { border: 0; background: none; color: inherit; padding: 0 2px; font-size: 1.05rem; line-height: 1; }
    .cloud-produk { display: flex; gap: 12px; align-items: center; min-width: 220px; }
    .cloud-produk .gambar { position: relative; flex: 0 0 68px; height: 48px; border-radius: 8px; overflow: hidden; background: #f1f5f9; color: #94a3b8; display: flex; align-items: center; justify-content: center; }
    .cloud-produk img { position: absolute; inset: 0; width: 100%; height: 100%; object-fit: cover; object-position: top; }
    .cloud table.dataTable { width: 100% !important; }
    .cloud table.dataTable td { vertical-align: middle; overflow-wrap: anywhere; }
    .cloud .cloud-aksi { white-space: nowrap; }
    .cloud .dataTables_processing { z-index: 2; }
    @media (max-width: 576px) { .cloud-filter { grid-template-columns: repeat(2, minmax(0, 1fr)); } }
</style>
@endpush
<div class="cloud-kepala">
    <div>
        <h1>{{ $heading }}</h1>
        <p>{{ $text }}</p>
    </div>
    @yield('cloud-action')
</div>
<nav class="cloud-nav" aria-label="Menu Template Cloud Host">
    @foreach(['produk' => ['Produk', 'index', 'fa-cube'], 'klien' => ['Klien CMS', 'clients', 'fa-users'], 'riwayat' => ['Riwayat', 'activity', 'fa-history']] as $key => [$label, $route, $icon])
        <a wire:navigate href="{{ route('template-cloud-host.' . $route) }}" class="{{ $active === $key ? 'aktif' : '' }}" @if($active === $key) aria-current="page" @endif><i class="fa {{ $icon }}"></i> {{ $label }}</a>
    @endforeach
</nav>
@if(!($ready ?? true))
    <div class="alert alert-warning">Pencatatan pemasangan belum aktif. Jalankan <code>php artisan migrate</code> di server ini.</div>
@endif
