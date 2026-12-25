<?php

namespace App\Http\Controllers\Plugins\TemplateCloudHost;

use App\Http\Controllers\Controller;
use App\Models\Plugins\TemplateCloudHost\CloudClient;
use App\Models\Plugins\TemplateCloudHost\CloudInstall;
use App\Models\Plugins\TemplateCloudHost\CloudPurchase;
use App\Models\Plugins\TemplateCloudHost\CloudTemplate;
use Closure;
use Illuminate\Http\Request;
use Illuminate\Http\UploadedFile;
use Illuminate\Routing\Controllers\HasMiddleware;
use Illuminate\Support\Carbon;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use Leazycms\Web\Support\SiteCategory;
use Yajra\DataTables\DataTables;

/** Halaman admin Template Cloud Host: produk, klien CMS, dan riwayat pembelian serta pemasangan. */
class CloudAdminController extends Controller implements HasMiddleware
{
    /** Pola domain yang hanya dipakai di komputer pengembang. */
    private const LOCAL_DOMAINS = ['%localhost%', '%127.0.0.1%', '%.test', '%.test:%', '%.local', '%.local:%', '%192.168.%'];

    public static function middleware(): array
    {
        // Rute plugin hanya memeriksa login, sedangkan halaman ini memuat API key klien dan data penjualan
        return [
            function (Request $request, Closure $next) {
                admin_only();

                return $next($request);
            },
        ];
    }

    // ---------------------------------------------------------------- Produk

    public function index()
    {
        return view('template-cloud-host::index', [
            'ready' => CloudInstall::ready(),
            'categories' => CloudTemplate::whereNotNull('category')->distinct()->pluck('category')
                ->flatMap(fn ($names) => SiteCategory::split($names))->unique()->sort()->values(),
        ]);
    }

    public function data(Request $request)
    {
        $ready = CloudInstall::ready();
        $query = CloudTemplate::query()
            ->withCount(['purchases as sold' => fn ($q) => $q->where('status', 'paid')])
            ->withSum(['purchases as revenue' => fn ($q) => $q->where('status', 'paid')], 'amount');
        if ($ready) {
            $query->withCount('installs as installs_total')
                ->selectSub(CloudInstall::selectRaw('count(distinct cloud_client_id)')->whereColumn('cloud_template_id', 'cloud_templates.id'), 'installs_clients');
        }

        if (in_array($request->tipe, ['template', 'plugin'], true)) {
            $query->where('type', $request->tipe);
        }
        if (in_array($request->harga, ['gratis', 'premium'], true)) {
            $query->where('is_premium', $request->harga === 'premium');
        }
        if (in_array($request->status, ['aktif', 'nonaktif'], true)) {
            $query->where('is_active', $request->status === 'aktif');
        }
        if ($category = $this->text($request->kategori)) {
            // Nama lama di database ikut tersaring sebagai nama barunya
            $stored = CloudTemplate::whereNotNull('category')->distinct()->pluck('category')
                ->filter(fn ($names) => in_array($category, SiteCategory::split($names), true));
            $query->whereIn('category', $stored->values());
        }

        return DataTables::of($query)
            ->addColumn('produk', fn ($row) => view('template-cloud-host::partials.cell-product', ['row' => $row])->render())
            ->filterColumn('produk', fn ($q, $word) => $q->where(fn ($w) => $w->where('name', 'like', "%$word%")
                ->orWhere('slug', 'like', "%$word%")->orWhere('author', 'like', "%$word%")->orWhere('category', 'like', "%$word%")))
            ->orderColumn('produk', 'name $1')
            ->addColumn('kategori', fn ($row) => collect(SiteCategory::split($row->category))
                ->map(fn ($name) => '<span class="badge badge-light border">' . e($name) . '</span>')->implode(' ') ?: '<span class="text-muted">-</span>')
            ->addColumn('harga', fn ($row) => !$row->is_premium ? '<span class="text-success font-weight-bold">Gratis</span>'
                : '<strong>' . $this->rupiah($row->discount_price > 0 ? $row->discount_price : $row->price) . '</strong>'
                . ($row->discount_price > 0 ? '<br><del class="small text-muted">' . $this->rupiah($row->price) . '</del>' : ''))
            ->orderColumn('harga', 'case when is_premium then case when discount_price > 0 then discount_price else price end else 0 end $1')
            ->addColumn('penjualan', fn ($row) => $this->activityLink('pembelian', ['produk' => $row->id], number_format($row->sold, 0, ',', '.') . ' terjual')
                . ($row->revenue > 0 ? '<br><small class="text-muted">' . $this->rupiah($row->revenue) . '</small>' : ''))
            ->orderColumn('penjualan', 'sold $1')
            ->addColumn('pemasangan', fn ($row) => $ready ? $this->activityLink('pemasangan', ['produk' => $row->id], number_format($row->installs_total, 0, ',', '.') . ' kali')
                . '<br><small class="text-muted">' . number_format($row->installs_clients, 0, ',', '.') . ' klien</small>' : '-')
            ->orderColumn('pemasangan', $ready ? 'installs_total $1' : 'name $1')
            ->addColumn('status', fn ($row) => $this->badge($row->is_active, 'Aktif', 'Nonaktif'))
            ->addColumn('aksi', fn ($row) => view('template-cloud-host::partials.actions-product', ['row' => $row])->render())
            ->only(['produk', 'kategori', 'harga', 'penjualan', 'pemasangan', 'status', 'aksi'])
            ->rawColumns(['produk', 'kategori', 'harga', 'penjualan', 'pemasangan', 'status', 'aksi'])
            ->toJson();
    }

    public function create()
    {
        return view('template-cloud-host::form', ['template' => new CloudTemplate(['type' => 'template', 'is_active' => true])]);
    }

    public function edit($id)
    {
        return view('template-cloud-host::form', ['template' => CloudTemplate::findOrFail($id)]);
    }

    public function store(Request $request)
    {
        CloudTemplate::create($this->productData($request) + ['is_active' => true]);

        return to_route('template-cloud-host.index')->with('success', 'Produk berhasil ditambahkan.');
    }

    public function update(Request $request, $id)
    {
        $template = CloudTemplate::findOrFail($id);
        $template->update($this->productData($request, $template));

        return to_route('template-cloud-host.index')->with('success', 'Produk berhasil diperbarui.');
    }

    public function toggleActive(Request $request, $id)
    {
        $template = CloudTemplate::findOrFail($id);
        $template->update(['is_active' => !$template->is_active]);

        return $this->done($request, $template->name . ($template->is_active ? ' tampil di toko.' : ' disembunyikan dari toko.'));
    }

    public function destroy(Request $request, $id)
    {
        $template = CloudTemplate::findOrFail($id);
        // Menghapus produk ikut menghapus catatan pembeliannya, dan pembeli kehilangan lisensi
        if ($sold = $template->purchases()->where('status', 'paid')->count()) {
            return $this->done($request, "Tidak bisa dihapus karena sudah ada $sold pembelian lunas. Nonaktifkan saja produk ini.", false);
        }
        $template->delete();

        return $this->done($request, 'Produk berhasil dihapus.');
    }

    // ---------------------------------------------------------------- Klien

    public function clients()
    {
        $versions = CloudClient::whereNotNull('php_version')->distinct()->pluck('php_version')
            ->map(fn ($version) => preg_match('/^\d+\.\d+/', $version, $m) ? $m[0] : null)->filter()->unique()
            ->sort('version_compare')->reverse()->values();

        return view('template-cloud-host::clients', [
            'ready' => CloudInstall::ready(),
            'phpVersions' => $versions,
            'systems' => CloudClient::whereNotNull('os')->where('os', '!=', '')->distinct()->orderBy('os')->pluck('os'),
            'products' => CloudTemplate::orderBy('name')->get(['id', 'name']),
        ]);
    }

    public function clientsData(Request $request)
    {
        $ready = CloudInstall::ready();
        $paid = fn ($q) => $q->where('status', 'paid');
        $query = CloudClient::query()->withCount(['purchases as bought' => $paid])->withSum(['purchases as spent' => $paid], 'amount');
        if ($ready) {
            $query->withCount('installs as installs_total');
        }

        if (in_array($request->status, ['aktif', 'diblokir'], true)) {
            $query->where('is_active', $request->status === 'aktif');
        }
        if (in_array($request->lingkungan, ['publik', 'lokal'], true)) {
            $local = function ($q) {
                foreach (self::LOCAL_DOMAINS as $pattern) {
                    $q->orWhere('domain', 'like', $pattern);
                }
            };
            $request->lingkungan === 'lokal' ? $query->where($local) : $query->whereNot($local);
        }
        if ($ready && in_array($request->verifikasi, ['ya', 'belum'], true)) {
            $request->verifikasi === 'ya' ? $query->whereNotNull('verified_at') : $query->whereNull('verified_at');
        }
        if ($php = $this->text($request->php)) {
            $query->where(fn ($q) => $q->where('php_version', $php)->orWhere('php_version', 'like', $php . '.%'));
        }
        if ($os = $this->text($request->os)) {
            $query->where('os', $os);
        }
        match ($request->aktivitas) {
            'beli' => $query->whereHas('purchases', $paid),
            'menunggu' => $query->whereHas('purchases', fn ($q) => $q->where('status', 'pending'))->whereDoesntHave('purchases', $paid),
            'pasang' => $ready ? $query->whereHas('installs') : null,
            'kosong' => $query->whereDoesntHave('purchases')->when($ready, fn ($q) => $q->whereDoesntHave('installs')),
            default => null,
        };
        if ($product = $this->text($request->produk)) {
            $query->where(function ($q) use ($product, $paid, $ready) {
                $q->whereHas('purchases', fn ($p) => $paid($p)->where('cloud_template_id', $product));
                if ($ready) {
                    $q->orWhereHas('installs', fn ($i) => $i->where('cloud_template_id', $product));
                }
            });
        }
        if ($ready && in_array($request->terhubung, ['7', '30', 'lama', 'belum'], true)) {
            match ($request->terhubung) {
                'belum' => $query->whereNull('last_seen_at'),
                'lama' => $query->where('last_seen_at', '<', now()->subDays(90)),
                default => $query->where('last_seen_at', '>=', now()->subDays((int) $request->terhubung)),
            };
        }
        $this->dateRange($query, $request);

        return DataTables::of($query)
            ->withQuery('ringkasan', fn ($q) => $this->clientSummary($this->allPages($q)))
            ->addColumn('klien', fn ($row) => view('template-cloud-host::partials.cell-client', ['client' => $row, 'withKey' => true])->render())
            ->filterColumn('klien', fn ($q, $word) => $q->where(fn ($w) => $w->where('domain', 'like', "%$word%")
                ->orWhere('server_ip', 'like', "%$word%")->orWhere('api_key', $word)))
            ->orderColumn('klien', 'domain $1')
            ->addColumn('server', fn ($row) => e($row->server_ip ?: '-') . '<br><small class="text-muted">' . e(trim(($row->os ?: '') . ($row->php_version ? ' · PHP ' . $row->php_version : ''), ' ·') ?: '-') . '</small>')
            ->addColumn('terdaftar', fn ($row) => $this->date($row->created_at))
            ->orderColumn('terdaftar', 'created_at $1')
            ->addColumn('terhubung', fn ($row) => $this->date($row->last_seen_at, 'Belum tercatat'))
            ->orderColumn('terhubung', $ready ? 'last_seen_at $1' : 'created_at $1')
            ->addColumn('pembelian', fn ($row) => $this->activityLink('pembelian', ['klien' => $row->id], number_format($row->bought, 0, ',', '.') . ' lunas')
                . ($row->spent > 0 ? '<br><small class="text-muted">' . $this->rupiah($row->spent) . '</small>' : ''))
            ->orderColumn('pembelian', 'spent $1')
            ->addColumn('pemasangan', fn ($row) => $ready ? $this->activityLink('pemasangan', ['klien' => $row->id], number_format($row->installs_total, 0, ',', '.') . ' kali') : '-')
            ->orderColumn('pemasangan', $ready ? 'installs_total $1' : 'domain $1')
            ->addColumn('status', fn ($row) => $this->badge($row->is_active, 'Aktif', 'Diblokir', 'danger'))
            ->addColumn('aksi', fn ($row) => view('template-cloud-host::partials.actions-client', ['client' => $row])->render())
            ->only(['klien', 'server', 'terdaftar', 'terhubung', 'pembelian', 'pemasangan', 'status', 'aksi'])
            ->rawColumns(['klien', 'server', 'terdaftar', 'terhubung', 'pembelian', 'pemasangan', 'status', 'aksi'])
            ->toJson();
    }

    public function toggleClient(Request $request, $id)
    {
        $client = CloudClient::findOrFail($id);
        $client->update(['is_active' => !$client->is_active]);

        return $this->done($request, $client->host . ($client->is_active ? ' diaktifkan.' : ' diblokir.'));
    }

    public function destroyClient(Request $request, $id)
    {
        $client = CloudClient::findOrFail($id);
        // Menghapus klien ikut menghapus catatan pembelian dan lisensinya
        if ($bought = $client->purchases()->where('status', 'paid')->count()) {
            return $this->done($request, "Tidak bisa dihapus karena klien ini punya $bought pembelian lunas. Blokir saja klien ini.", false);
        }
        $client->delete();

        return $this->done($request, 'Klien berhasil dihapus.');
    }

    // ---------------------------------------------------------------- Riwayat

    public function history($id)
    {
        return to_route('template-cloud-host.activity', ['produk' => $id]);
    }

    public function activity(Request $request)
    {
        $kind = $request->jenis === 'pemasangan' ? 'pemasangan' : 'pembelian';

        return view('template-cloud-host::history', [
            'ready' => CloudInstall::ready(),
            'kind' => $kind,
            'products' => CloudTemplate::orderBy('name')->get(['id', 'name', 'type']),
            'client' => $this->text($request->klien) ? CloudClient::find($request->klien) : null,
            'statuses' => $kind === 'pembelian' ? CloudPurchase::STATUSES : CloudInstall::KINDS,
        ]);
    }

    public function activityData(Request $request)
    {
        $installs = $request->jenis === 'pemasangan';
        abort_if($installs && !CloudInstall::ready(), 409, 'Jalankan php artisan migrate terlebih dahulu.');

        $query = ($installs ? CloudInstall::query() : CloudPurchase::query())->with(['client', 'template']);
        if ($product = $this->text($request->produk)) {
            $query->where('cloud_template_id', $product);
        }
        if ($client = $this->text($request->klien)) {
            $query->where('cloud_client_id', $client);
        }
        if (in_array($request->tipe, ['template', 'plugin'], true)) {
            $query->whereHas('template', fn ($q) => $q->where('type', $request->tipe));
        }
        if (array_key_exists((string) $this->text($request->status), $installs ? CloudInstall::KINDS : CloudPurchase::STATUSES)) {
            $query->where($installs ? 'kind' : 'status', $request->status);
        }
        $this->dateRange($query, $request);

        $table = DataTables::of($query)
            ->withQuery('ringkasan', fn ($q) => $installs ? $this->installSummary($this->allPages($q)) : $this->purchaseSummary($this->allPages($q)))
            ->addColumn('tanggal', fn ($row) => $this->date($row->created_at))
            ->orderColumn('tanggal', 'created_at $1')
            ->addColumn('klien', fn ($row) => $row->client ? view('template-cloud-host::partials.cell-client', ['client' => $row->client, 'withKey' => false])->render() : '-')
            ->filterColumn('klien', fn ($q, $word) => $q->whereHas('client', fn ($c) => $c->where('domain', 'like', "%$word%")))
            ->addColumn('produk', fn ($row) => $row->template ? '<strong>' . e($row->template->name) . '</strong><br><small class="text-muted">' . e(ucfirst($row->template->type)) . '</small>' : '-')
            ->filterColumn('produk', fn ($q, $word) => $q->whereHas('template', fn ($t) => $t->where('name', 'like', "%$word%")));

        if ($installs) {
            $columns = ['tanggal', 'klien', 'produk', 'versi', 'jenis', 'ip'];
            $table->addColumn('versi', fn ($row) => $row->version ? e($row->version) : '-')
                ->addColumn('jenis', fn ($row) => '<span class="badge badge-' . (['baru' => 'success', 'update' => 'info'][$row->kind] ?? 'secondary') . '">' . e(CloudInstall::KINDS[$row->kind] ?? $row->kind) . '</span>')
                ->editColumn('ip', fn ($row) => e($row->ip ?: '-'));
        } else {
            $columns = ['tanggal', 'klien', 'produk', 'tagihan', 'jumlah', 'status'];
            $table->addColumn('tagihan', fn ($row) => '<code>' . e($row->order_id ?: '-') . '</code><br><small class="text-muted">' . e($row->payment_method ?: '-') . '</small>')
                ->filterColumn('tagihan', fn ($q, $word) => $q->where('order_id', 'like', "%$word%"))
                ->addColumn('jumlah', fn ($row) => '<strong>' . $this->rupiah($row->amount) . '</strong>')
                ->orderColumn('jumlah', 'amount $1')
                ->editColumn('status', fn ($row) => '<span class="badge badge-' . (['paid' => 'success', 'pending' => 'warning'][$row->status] ?? 'danger') . '">' . e(CloudPurchase::STATUSES[$row->status] ?? $row->status) . '</span>');
        }

        return $table->only($columns)->rawColumns($columns)->toJson();
    }

    // ---------------------------------------------------------------- Bantuan

    /** Periksa formulir produk, lalu susun isi yang disimpan. */
    private function productData(Request $request, ?CloudTemplate $template = null): array
    {
        $location = ['string', 'max:255', 'regex:#^(/?media/|https?://)#i'];
        $image = fn (string $field) => $request->hasFile($field) ? ['image', 'max:4096'] : $location;
        $isPremium = $request->boolean('is_premium');

        $valid = $request->validate([
            'name' => 'required|string|max:255',
            'type' => 'required|in:template,plugin',
            'slug' => ['required', 'string', 'max:255', 'regex:/^[a-z0-9]+(?:[-_][a-z0-9]+)*$/i', Rule::unique('cloud_templates', 'slug')->ignore($template?->id)],
            'category' => 'nullable|array|max:2',
            'category.*' => 'nullable|string|max:100|not_regex:/,/',
            'version' => 'nullable|string|max:50',
            'description' => 'nullable|string|max:5000',
            'author' => 'nullable|string|max:255',
            'price' => $isPremium ? 'required|integer|min:1000|max:1000000000' : 'nullable',
            'discount_price' => $isPremium ? 'nullable|integer|min:0|lt:price' : 'nullable',
            'demo_url' => 'nullable|url:http,https|max:255',
            'thumbnail' => ['nullable', ...$image('thumbnail')],
            'zip_file' => [$template ? 'nullable' : 'required', ...($request->hasFile('zip_file') ? ['file', 'mimes:zip', 'max:50000'] : [...$location, 'ends_with:.zip,.ZIP'])],
            'screenshots' => 'nullable|array|max:20',
            'screenshots.*' => ['nullable', ...$location],
            'new_screenshots' => 'nullable|array|max:20',
            'new_screenshots.*' => ['nullable', ...$image('new_screenshots')],
        ], [
            'slug.regex' => 'Slug hanya boleh berisi huruf, angka, tanda hubung, dan garis bawah.',
            'slug.unique' => 'Slug ini sudah dipakai produk lain.',
            'price.required' => 'Harga wajib diisi untuk produk premium.',
            'price.min' => 'Harga produk premium minimal Rp 1.000.',
            'discount_price.lt' => 'Harga diskon harus lebih kecil dari harga asli.',
            'zip_file.required' => 'Berkas ZIP wajib dipilih.',
            'zip_file.ends_with' => 'Berkas produk harus berupa ZIP.',
        ], [
            'name' => 'nama produk', 'type' => 'tipe', 'category' => 'kategori', 'version' => 'versi', 'description' => 'deskripsi',
            'author' => 'pembuat', 'price' => 'harga', 'discount_price' => 'harga diskon', 'demo_url' => 'link demo', 'zip_file' => 'berkas ZIP',
        ]);

        $data = [
            'name' => $valid['name'],
            'type' => $valid['type'],
            'slug' => $valid['slug'],
            'category' => implode(', ', SiteCategory::split(implode(',', $valid['category'] ?? []))) ?: null,
            'version' => $valid['version'] ?? null,
            'description' => $valid['description'] ?? null,
            'author' => $valid['author'] ?? null,
            'is_premium' => $isPremium,
            'price' => $isPremium ? (int) $valid['price'] : 0,
            'discount_price' => $isPremium ? (int) ($valid['discount_price'] ?? 0) : 0,
            'demo_url' => $valid['demo_url'] ?? null,
        ];
        if ($request->has('is_active')) {
            $data['is_active'] = $request->boolean('is_active');
        }

        foreach (['thumbnail', 'zip_file'] as $field) {
            if (!empty($valid[$field])) {
                $data[$field] = $this->storedPath($valid[$field]);
            }
        }
        // Penanda ini dikirim formulir, supaya semua screenshot bisa dihapus tanpa menebak dari isian yang kosong
        if ($request->has('screenshots_sent')) {
            $data['screenshots'] = array_values(array_unique(array_map([$this, 'storedPath'],
                array_filter([...($valid['screenshots'] ?? []), ...($valid['new_screenshots'] ?? [])])))) ?: null;
        }

        return $data;
    }

    /** Alamat dari Media Manager dipakai apa adanya. Berkas yang dikirim langsung disimpan di public/media. */
    private function storedPath(string|UploadedFile $value): string
    {
        if (is_string($value)) {
            return preg_match('#^https?://#i', $value) ? $value : '/' . ltrim($value, '/');
        }
        $name = time() . '_' . Str::lower(Str::random(6)) . '_' . (Str::slug(pathinfo($value->getClientOriginalName(), PATHINFO_FILENAME)) ?: 'berkas') . '.' . $value->extension();
        $value->move(public_path('media'), $name);

        return '/media/' . $name;
    }

    /** Tabel mengirim permintaan JSON; tanpa JavaScript jawabannya tetap berupa pengalihan. */
    private function done(Request $request, string $message, bool $ok = true)
    {
        return $request->expectsJson()
            ? response()->json(['message' => $message], $ok ? 200 : 422)
            : back()->with($ok ? 'success' : 'danger', $message);
    }

    private function text(mixed $value): ?string
    {
        return is_string($value) && trim($value) !== '' ? trim($value) : null;
    }

    private function dateRange($query, Request $request): void
    {
        foreach (['dari' => ['>=', 'startOfDay'], 'sampai' => ['<=', 'endOfDay']] as $field => [$operator, $edge]) {
            if (preg_match('/^\d{4}-\d{2}-\d{2}$/', (string) $this->text($request->input($field)))) {
                $query->where('created_at', $operator, Carbon::parse($request->input($field))->{$edge}());
            }
        }
    }

    /** Query dari DataTables sudah dipotong per halaman, sedangkan ringkasan menghitung semua hasil saringan. */
    private function allPages($query)
    {
        $query = (clone $query)->reorder();
        $query->getQuery()->limit = null;
        $query->getQuery()->offset = null;

        return $query;
    }

    private function clientSummary($query): array
    {
        $ids = (clone $query)->toBase()->select('cloud_clients.id');

        return [
            'Klien' => $this->number((clone $query)->count()),
            'Diblokir' => $this->number((clone $query)->where('is_active', false)->count()),
            'Pernah membeli' => $this->number(CloudPurchase::where('status', 'paid')->whereIn('cloud_client_id', $ids)->distinct()->count('cloud_client_id')),
            'Total belanja' => $this->rupiah(CloudPurchase::where('status', 'paid')->whereIn('cloud_client_id', $ids)->sum('amount')),
        ];
    }

    private function purchaseSummary($query): array
    {
        $of = fn (string $status) => (clone $query)->where('status', $status);

        return [
            'Pendapatan' => $this->rupiah($of('paid')->sum('amount')),
            'Lunas' => $this->number($of('paid')->count()),
            'Menunggu pembayaran' => $this->number($of('pending')->count()),
            'Gagal' => $this->number($of('failed')->count()),
        ];
    }

    private function installSummary($query): array
    {
        return [
            'Pemasangan' => $this->number((clone $query)->count()),
            'Pasang pertama' => $this->number((clone $query)->where('kind', 'baru')->count()),
            'Klien' => $this->number((clone $query)->distinct()->count('cloud_client_id')),
            'Produk' => $this->number((clone $query)->distinct()->count('cloud_template_id')),
        ];
    }

    private function activityLink(string $kind, array $filter, string $label): string
    {
        return '<a wire:navigate href="' . e(route('template-cloud-host.activity', ['jenis' => $kind] + $filter)) . '">' . e($label) . '</a>';
    }

    private function badge($active, string $yes, string $no, string $color = 'secondary'): string
    {
        return $active ? '<span class="badge badge-success">' . $yes . '</span>' : '<span class="badge badge-' . $color . '">' . $no . '</span>';
    }

    private function date(?Carbon $date, string $empty = '-'): string
    {
        return $date ? e($date->translatedFormat('d M Y')) . '<br><small class="text-muted">' . e($date->format('H:i') . ' · ' . $date->diffForHumans()) . '</small>'
            : '<span class="text-muted">' . $empty . '</span>';
    }

    private function number($value): string
    {
        return number_format((float) $value, 0, ',', '.');
    }

    private function rupiah($value): string
    {
        return 'Rp ' . $this->number($value);
    }
}
