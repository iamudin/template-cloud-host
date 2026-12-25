<?php

namespace App\Http\Controllers\Plugins\TemplateCloudHost;

use App\Http\Controllers\Controller;
use App\Models\Plugins\TemplateCloudHost\CloudClient;
use App\Models\Plugins\TemplateCloudHost\CloudInstall;
use App\Models\Plugins\TemplateCloudHost\CloudPurchase;
use App\Models\Plugins\TemplateCloudHost\CloudTemplate;
use App\Models\Plugins\TemplateCloudHost\DomainProof;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Leazycms\Web\Support\SiteCategory;

/** API untuk CMS klien, halaman pembayaran, dan webhook. Halaman admin ada di CloudAdminController. */
class CloudTemplateController extends Controller
{
    /** Tagihan Aulaa berlaku 60 menit. Diberi jarak supaya pelanggan tidak diarahkan ke tagihan yang hampir habis. */
    private const MENIT_TAGIHAN_DIPAKAI_LAGI = 50;

    public function verifyPurchase(Request $request)
    {
        $apiKey = $request->input('api_key');
        $slug = $request->input('slug');

        if (!$apiKey || !$slug) {
            return response()->json(['valid' => false, 'error' => 'API Key and Slug required'], 400);
        }

        $client = CloudClient::fromKey($apiKey);
        if (!$client) {
            return response()->json(['valid' => false, 'error' => 'Unauthorized or API Key inactive'], 401);
        }

        $template = CloudTemplate::where('slug', $slug)->first();
        if (!$template) {
            return response()->json(['valid' => false, 'error' => 'Template not found'], 404);
        }

        if (!$template->is_premium) {
            return response()->json(['valid' => true, 'is_premium' => false]);
        }

        $hasPurchased = CloudPurchase::where('cloud_client_id', $client->id)
            ->where('cloud_template_id', $template->id)
            ->where('status', 'paid')
            ->exists();

        return response()->json([
            'valid' => $hasPurchased,
            'is_premium' => true,
        ]);
    }

    public function fetchApi(Request $request)
    {
        $apiKey = $request->input('api_key');
        if (!$apiKey) {
            return response()->json(['error' => 'API Key required'], 401);
        }
        $client = CloudClient::fromKey($apiKey);
        if (!$client) {
            return response()->json(['error' => 'Unauthorized or API Key inactive'], 401);
        }

        $query = CloudTemplate::with('files')->where('is_active', true);

        if ($request->has('type') && $request->type) {
            $query->where('type', $request->type);
        } else {
            $query->where('type', 'template');
        }

        if ($request->has('search') && $request->search) {
            $query->where(function ($q) use ($request) {
                $q->where('name', 'like', '%' . $request->search . '%')
                    ->orWhere('description', 'like', '%' . $request->search . '%');
            });
        }

        $templates = $query->get();
        if ($request->filled('category') && is_string($request->category)) {
            // Satu template boleh punya dua kategori, misalnya "Desa, Sekolah". CMS lama masih mengirim nama lama.
            $wanted = array_map('mb_strtolower', SiteCategory::split($request->category));
            $templates = $templates->filter(fn ($template) => array_intersect($wanted, array_map('mb_strtolower', SiteCategory::split($template->category))))->values();
        }

        $templates = $templates->map(function ($template) use ($apiKey, $client) {
            $isPurchased = false;
            if ($template->is_premium) {
                $purchase = CloudPurchase::where('cloud_client_id', $client->id)
                    ->where('cloud_template_id', $template->id)
                    ->where('status', 'paid')
                    ->first();
                if ($purchase) {
                    $isPurchased = true;
                }
            } else {
                $isPurchased = true; // Free templates are always 'purchased'
            }

            $payload = encrypt(['template_id' => $template->id, 'api_key' => $apiKey]);

            return [
                'id' => $template->id,
                'name' => $template->name,
                'type' => $template->type,
                'slug' => $template->slug ?? \Illuminate\Support\Str::slug($template->name),
                'category' => implode(', ', SiteCategory::split($template->category)) ?: null,
                'thumbnail' => $template->thumbnail_url,
                'screenshots' => $template->screenshots_urls,
                'url' => url("api/download-template/{$payload}"),
                'version' => $template->version,
                'description' => $template->description,
                'author' => $template->author,
                'is_premium' => $template->is_premium,
                'price' => $template->price,
                'discount_price' => $template->discount_price,
                'demo_url' => $template->demo_url,
                'is_purchased' => $isPurchased,
                'checkout_url' => url("checkout/{$payload}"),
            ];
        });

        return response()->json($templates);
    }

    public function fetchTemplateDetailApi(Request $request, $id)
    {
        $apiKey = $request->input('api_key');
        if (!$apiKey) {
            return response()->json(['error' => 'API Key required'], 401);
        }
        $client = CloudClient::fromKey($apiKey);
        if (!$client) {
            return response()->json(['error' => 'Unauthorized or API Key inactive'], 401);
        }

        $template = CloudTemplate::with('files')->where('id', $id)->where('is_active', true)->first();
        if (!$template) {
            return response()->json(['error' => 'Template not found'], 404);
        }

        $isPurchased = false;
        if ($template->is_premium) {
            $purchase = CloudPurchase::where('cloud_client_id', $client->id)
                ->where('cloud_template_id', $template->id)
                ->where('status', 'paid')
                ->first();
            if ($purchase) {
                $isPurchased = true;
            }
        } else {
            $isPurchased = true;
        }

        $payload = encrypt(['template_id' => $template->id, 'api_key' => $apiKey]);

        return response()->json([
            'id' => $template->id,
            'name' => $template->name,
            'slug' => $template->slug ?? \Illuminate\Support\Str::slug($template->name),
            'category' => implode(', ', SiteCategory::split($template->category)) ?: null,
            'thumbnail' => $template->thumbnail_url,
            'screenshots' => $template->screenshots_urls,
            'url' => url("api/download-template/{$payload}"),
            'version' => $template->version,
            'description' => $template->description,
            'author' => $template->author,
            'is_premium' => $template->is_premium,
            'price' => $template->price,
            'discount_price' => $template->discount_price,
            'demo_url' => $template->demo_url,
            'is_purchased' => $isPurchased,
            'checkout_url' => url("checkout/{$payload}"),
        ]);
    }

    public function downloadTemplate(Request $request, $payload)
    {
        try {
            $data = decrypt($payload);
            $id = $data['template_id'];
            $apiKey = $data['api_key'];
        } catch (\Exception $e) {
            return response()->json(['error' => 'Invalid or expired payload'], 400);
        }

        if (!$apiKey) {
            return response()->json(['error' => 'API Key required'], 401);
        }
        $client = CloudClient::fromKey($apiKey);
        if (!$client) {
            return response()->json(['error' => 'Unauthorized or API Key inactive'], 401);
        }

        $template = CloudTemplate::findOrFail($id);
        if (!$template->is_active) {
            return response()->json(['error' => 'Template not found or inactive'], 404);
        }

        if ($template->is_premium) {
            $purchase = CloudPurchase::where('cloud_client_id', $client->id)
                ->where('cloud_template_id', $template->id)
                ->where('status', 'paid')
                ->first();

            if (!$purchase) {
                return response()->json(['error' => 'Payment required to download this premium template'], 402);
            }
        }

        $zipFile = $template->zip_file;
        $fileName = $template->slug . '-v' . ltrim((string) $template->version, 'vV') . '.zip';

        if ($zipFile && str_starts_with($zipFile, 'http')) {
            CloudInstall::record($client, $template, $request->ip());

            return redirect($zipFile);
        }

        if ($zipFile) {
            // Berkas dari Media Manager bisa berada di disk lokal maupun S3/R2
            $media = media($zipFile);
            if ($media->isExists() && Storage::disk($media->disk())->exists($media->getData()->file_path)) {
                CloudInstall::record($client, $template, $request->ip());

                return Storage::disk($media->disk())->download($media->getData()->file_path, $fileName);
            }

            // Unggahan lama yang langsung disimpan di folder public
            $publicPath = public_path(ltrim($zipFile, '/'));
            if (is_file($publicPath)) {
                CloudInstall::record($client, $template, $request->ip());

                return response()->download($publicPath, $fileName);
            }
        }

        return response()->json(['error' => 'File not found in database or disk'], 404);
    }

    public function registerClient(Request $request)
    {
        $request->validate([
            'domain' => ['required', 'string', 'max:191', 'regex:#^(https?://)?[a-z0-9._-]+(:\d{1,5})?(/[\w./-]*)?$#i'],
            'proof' => ['nullable', 'string', 'regex:/^[A-Za-z0-9]{40}$/'],
        ]);

        $domain = $request->domain;
        $client = CloudClient::where('domain', $domain)->first();
        $proven = $request->filled('proof') && DomainProof::check($domain, $request->proof);

        if (!$client) {
            $client = new CloudClient([
                'domain' => $domain,
                'api_key' => Str::random(32),
                'server_ip' => $this->info($request, 'server_ip'),
                'php_version' => $this->info($request, 'php_version'),
                'os' => $this->info($request, 'os'),
                'user_agent' => Str::limit((string) $request->userAgent(), 500, ''),
                'is_active' => true,
            ]);
            $client->markVerified($proven);
            $client->save();
        } elseif ($proven) {
            // Key yang terbit sebelum domainnya terbukti mungkin dipegang orang lain, jadi diganti
            if (!$client->verified_at) {
                $client->api_key = Str::random(32);
            }
            $client->markVerified(true);
            $client->save();
        } elseif (!DomainProof::isLocal($domain) || $client->purchases()->where('status', 'paid')->exists()) {
            // Domain lokal tidak bisa diperiksa dari sini. Key-nya tetap diberikan selama belum memuat lisensi berbayar.
            return response()->json([
                'message' => 'Domain ini sudah terdaftar dan kepemilikannya belum bisa dibuktikan. Perbarui LeazyCMS ke versi terbaru dan pastikan situs bisa dibuka dari internet, atau minta API key ke pengelola toko.',
            ], 403);
        }

        return response()->json([
            'api_key' => $client->api_key,
            'message' => 'Registered successfully',
        ]);
    }

    /** Keterangan server dari klien; hanya untuk ditampilkan ke admin. */
    private function info(Request $request, string $field): ?string
    {
        $value = $request->input($field);

        return is_string($value) && $value !== '' ? Str::limit($value, 100, '') : null;
    }

    public function checkoutPage(Request $request, $payload)
    {
        try {
            $data = decrypt($payload);
            $id = $data['template_id'];
            $apiKey = $data['api_key'];
        } catch (\Exception $e) {
            abort(400, 'Invalid or expired payload');
        }

        if (!$apiKey) {
            abort(401, 'API Key required');
        }

        $client = CloudClient::fromKey($apiKey);
        if (!$client) {
            abort(401, 'Unauthorized or API Key inactive');
        }

        $template = CloudTemplate::findOrFail($id);
        if (!$template->is_premium) {
            return redirect($client->domain . '/admin_path/appearance/template-store')->with('success', 'Template ini gratis.');
        }

        $returnUrl = $request->query('return_url', $client->domain . '/admin_path/appearance/template-store');

        $purchases = CloudPurchase::where('cloud_client_id', $client->id)
            ->where('cloud_template_id', $template->id);

        if ((clone $purchases)->where('status', 'paid')->exists()) {
            return redirect($returnUrl)->with('success', 'Template sudah dibeli.');
        }

        $finalPrice = (int) (($template->discount_price > 0) ? $template->discount_price : $template->price);

        // Tagihan lama hanya dipakai lagi bila masih berlaku dan harganya belum berubah.
        $purchase = (clone $purchases)->where('status', 'pending')
            ->where('amount', $finalPrice)
            ->whereNotNull('snap_token')
            ->where('created_at', '>', now()->subMinutes(self::MENIT_TAGIHAN_DIPAKAI_LAGI))
            ->latest('id')
            ->first();

        if (!$purchase) {
            // Setiap tagihan punya baris dan order_id sendiri. Baris lama sengaja tidak ditimpa,
            // supaya pembayaran yang terlambat masuk untuk tagihan lama tetap dikenali webhook.
            $orderId = 'TPL-' . $client->id . '-' . time() . '-' . \Illuminate\Support\Str::upper(\Illuminate\Support\Str::random(6));

            $response = \Illuminate\Support\Facades\Http::withToken(config('cloud.api_key'))
                ->post('https://api.aulaa.co/v1/payments', [
                    'order_id' => $orderId,
                    'amount' => $finalPrice,
                    'redirect_url' => $returnUrl
                ]);

            if (!$response->successful() || !$response->json('id')) {
                abort(500, 'Gagal terhubung ke Aulaa: ' . $response->body());
            }

            $purchase = CloudPurchase::create([
                'cloud_client_id' => $client->id,
                'cloud_template_id' => $template->id,
                'status' => 'pending',
                'amount' => $finalPrice,
                'snap_token' => $response->json('id'),
                'order_id' => $orderId
            ]);
        }

        return view('template-cloud-host::checkout', compact('template', 'purchase', 'client', 'returnUrl'));
    }

    public function aulaaCallback(Request $request)
    {
        $raw = $request->getContent();
        $sig = $request->header('X-Webhook-Signature', '');
        $secret = config('cloud.webhook_secret');

        if (!$secret) {
            return response()->json(['message' => 'Webhook secret not configured'], 500);
        }

        $expected = hash_hmac('sha256', $raw, $secret);
        if ($sig === '' || !hash_equals($expected, $sig)) {
            return response()->json(['message' => 'Invalid signature'], 401);
        }

        $data = json_decode($raw, true);
        if (!is_array($data) || empty($data['order_id']) || empty($data['status'])) {
            return response()->json(['message' => 'Invalid payload'], 400);
        }

        $purchase = CloudPurchase::where('order_id', $data['order_id'])->first();
        if (!$purchase) {
            return response()->json(['message' => 'Order not found'], 404);
        }

        $status = strtoupper($data['status']);

        if (isset($data['amount']) && (!is_numeric($data['amount']) || (float) $data['amount'] !== (float) $purchase->amount)) {
            \Illuminate\Support\Facades\Log::warning('Webhook Aulaa ditolak karena nominalnya tidak cocok.', [
                'order_id' => $purchase->order_id,
                'status' => $status,
                'nominal_tagihan' => (int) $purchase->amount,
                'nominal_webhook' => $data['amount'],
            ]);

            return response()->json(['message' => 'Amount mismatch'], 422);
        }

        if (in_array($status, ['PAID', 'SETTLED', 'SUCCESS'])) {
            $purchase->status = 'paid';
            $purchase->payment_method = $data['payment_method'] ?? 'aulaa';
            $purchase->save();
        } else if (in_array($status, ['EXPIRED', 'FAILED', 'CANCELLED'])) {
            // Syaratnya diperiksa database, supaya status lunas yang masuk bersamaan tidak tertimpa.
            CloudPurchase::whereKey($purchase->id)
                ->where('status', '!=', 'paid')
                ->update(['status' => 'failed']);
        }

        return response()->json(['message' => 'Success']);
    }

    public function fetchCategoriesApi(Request $request)
    {
        $apiKey = $request->api_key;
        $client = CloudClient::fromKey($apiKey);

        if (!$client) {
            return response()->json(['error' => 'Invalid or inactive API Key'], 401);
        }

        $type = $request->type ?? 'template';

        $categories = CloudTemplate::where('type', $type)
            ->whereNotNull('category')
            ->where('category', '!=', '')
            ->distinct()
            ->pluck('category');

        return response()->json($categories->flatMap(fn ($names) => SiteCategory::split($names))->unique()->values());
    }
}
