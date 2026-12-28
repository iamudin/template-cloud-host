{{--
    Tabel server side bersama. Variabel: $url, $columns ([data, bisa diurutkan, bisa dicari]), $order ([indeks, arah]), $fixed (parameter tetap).
    Filter diambil dari semua isian bernama di dalam [data-cloud-filter], dan ikut tersimpan di alamat halaman.
--}}
@php
    $kolomTabel = array_map(fn ($c) => ['data' => $c[0], 'name' => $c[0], 'orderable' => $c[1], 'searchable' => $c[2]], $columns);
    $isianTetap = (object) ($fixed ?? []);
@endphp
@push('scripts')
<script src="{{ url('backend/js/plugins/jquery.dataTables.min.js') }}"></script>
<script src="{{ url('backend/js/plugins/dataTables.bootstrap.min.js') }}"></script>
<script>
document.addEventListener('DOMContentLoaded', function () {
    var root = document.querySelector('.cloud');
    var tabel = root && root.querySelector('[data-cloud-tabel]');
    if (!tabel || tabel.dataset.siap || !$.fn.DataTable) return;
    tabel.dataset.siap = '1';

    var token = @json(csrf_token());
    var tetap = @json($isianTetap);
    var filter = root.querySelector('[data-cloud-filter]');
    var isian = Array.prototype.slice.call(filter.querySelectorAll('[name]'));
    var ringkas = root.querySelector('[data-cloud-ringkas]');

    function pesan(teks, tipe) {
        if (typeof window.notif === 'function') window.notif(teks, tipe); else window.alert(teks);
    }

    var dt = $(tabel).DataTable({
        processing: true,
        serverSide: true,
        autoWidth: false,
        searchDelay: 400,
        order: [@json($order)],
        lengthMenu: [10, 25, 50, 100],
        ajax: {
            url: @json($url),
            type: 'POST',
            headers: { 'X-CSRF-TOKEN': token },
            data: function (d) {
                isian.forEach(function (i) { d[i.name] = i.value; });
                return Object.assign(d, tetap);
            },
            error: function (xhr) {
                $(tabel).closest('.dataTables_wrapper').find('.dataTables_processing').hide();
                pesan(xhr.status === 419 ? 'Sesi sudah berakhir. Muat ulang halaman.' : 'Data gagal dimuat (' + xhr.status + ').', 'danger');
            }
        },
        columns: @json($kolomTabel),
        language: {
            search: 'Cari:', lengthMenu: 'Tampilkan _MENU_', processing: 'Memuat...', zeroRecords: 'Tidak ada data yang cocok.', emptyTable: 'Belum ada data.',
            info: '_START_ sampai _END_ dari _TOTAL_', infoEmpty: '0 data', infoFiltered: '(dari _MAX_)', paginate: { previous: 'Sebelumnya', next: 'Berikutnya' }
        }
    });
    $(tabel).wrap('<div class="table-responsive"></div>');

    $(tabel).on('xhr.dt', function (e, s, json) {
        if (!ringkas || !json || !json.ringkasan) return;
        ringkas.innerHTML = '';
        Object.keys(json.ringkasan).forEach(function (nama) {
            var kotak = document.createElement('div');
            kotak.appendChild(document.createElement('span')).textContent = nama;
            kotak.appendChild(document.createElement('strong')).textContent = json.ringkasan[nama];
            ringkas.appendChild(kotak);
        });
    });

    function terapkan() {
        var url = new URL(window.location.href);
        isian.forEach(function (i) { i.value ? url.searchParams.set(i.name, i.value) : url.searchParams.delete(i.name); });
        history.replaceState(history.state, '', url);
        dt.ajax.reload();
    }
    filter.addEventListener('change', terapkan);
    root.addEventListener('click', function (e) {
        var tombol = e.target.closest('[data-cloud-reset], [data-cloud-lepas], [data-cloud-salin], [data-cloud-aksi]');
        if (!tombol) return;

        if (tombol.hasAttribute('data-cloud-reset') || tombol.hasAttribute('data-cloud-lepas')) {
            var satu = tombol.getAttribute('data-cloud-lepas');
            isian.forEach(function (i) { if (!satu || i.name === satu) i.value = ''; });
            var chip = root.querySelector('.cloud-chip');
            if (chip) chip.remove();
            if (!satu) dt.search('');
            return terapkan();
        }

        if (tombol.hasAttribute('data-cloud-salin')) {
            var isi = tombol.getAttribute('data-cloud-salin');
            if (!navigator.clipboard) return window.prompt('Salin API key ini:', isi);
            return navigator.clipboard.writeText(isi).then(function () { pesan('API key disalin.', 'success'); }, function () { window.prompt('Salin API key ini:', isi); });
        }

        function kirim() {
            tombol.disabled = true;
            fetch(tombol.getAttribute('data-cloud-aksi'), {
                method: tombol.getAttribute('data-metode') || 'POST',
                headers: { 'X-CSRF-TOKEN': token, 'Accept': 'application/json', 'X-Requested-With': 'XMLHttpRequest' }
            }).then(function (r) {
                return r.json().catch(function () { return {}; }).then(function (j) {
                    pesan(j.message || (r.ok ? 'Berhasil.' : 'Permintaan gagal (' + r.status + ').'), r.ok ? 'success' : 'danger');
                    dt.ajax.reload(null, false);
                });
            }).catch(function () { pesan('Koneksi terputus. Coba lagi.', 'danger'); }).then(function () { tombol.disabled = false; });
        }
        var judul = tombol.getAttribute('data-judul');
        var teks = tombol.getAttribute('data-teks') || '';
        var tanya = window.konfirmasi || window.swal;
        if (typeof tanya === 'function') {
            tanya({ title: judul, text: teks, type: 'warning', showCancelButton: true, confirmButtonText: 'Ya, lanjutkan', cancelButtonText: 'Batal' }, function (ok) { if (ok) kirim(); });
        } else if (window.confirm(judul + '\n' + teks)) kirim();
    });
});
</script>
@include('cms::backend.layout.js')
@endpush
