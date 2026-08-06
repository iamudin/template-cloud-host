<?php

namespace App\Http\Controllers\Plugins\TemplateCloudHost;

use App\Http\Controllers\Controller;
use App\Models\Plugins\TemplateCloudHost\CloudTemplate;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class CloudTemplateController extends Controller
{
    public function index()
    {
        $templates = CloudTemplate::withCount([
            'purchases as paid_purchases_count' => function ($query) {
                $query->where('status', 'paid');
            }
        ])
            ->withSum([
                'purchases as total_revenue' => function ($query) {
                    $query->where('status', 'paid');
                }
            ], 'amount')
            ->orderBy('created_at', 'desc')->get();
        return view('template-cloud-host::index', compact('templates'));
    }

    public function create()
    {
        return view('template-cloud-host::create');
    }

    public function store(Request $request)
    {
        $rules = [
            'name' => 'required|string|max:255',
            'type' => 'required|in:template,plugin',
            'slug' => 'required|string|max:255|unique:cloud_templates,slug',
            'category' => 'nullable|string|max:255',
            'version' => 'nullable|string|max:50',
            'description' => 'nullable|string',
            'author' => 'nullable|string|max:255',
            'is_premium' => 'nullable|boolean',
            'price' => 'nullable|numeric|min:0',
            'demo_url' => 'nullable|url|max:255',
        ];

        if ($request->hasFile('thumbnail')) {
            $rules['thumbnail'] = 'nullable|image|max:2048';
        } else {
            $rules['thumbnail'] = 'nullable|string';
        }

        if ($request->hasFile('zip_file')) {
            $rules['zip_file'] = 'required|file|mimes:zip|max:50000';
        } else {
            $rules['zip_file'] = 'required|string';
        }

        if ($request->hasFile('screenshots')) {
            $rules['screenshots.*'] = 'nullable|image|max:2048';
        } else {
            $rules['screenshots.*'] = 'nullable|string';
        }

        $request->validate($rules);

        $data = [
            'name' => $request->name,
            'type' => $request->type,
            'slug' => $request->slug,
            'category' => $request->category,
            'is_active' => true,
            'version' => $request->version,
            'description' => $request->description,
            'author' => $request->author,
            'is_premium' => $request->has('is_premium'),
            'price' => $request->price ?? 0,
            'discount_price' => $request->discount_price ?? 0,
            'demo_url' => $request->demo_url,
        ];

        if ($request->hasFile('thumbnail')) {
            $file = $request->file('thumbnail');
            $fileName = time() . '_' . $file->getClientOriginalName();
            $file->move(public_path('media'), $fileName);
            $data['thumbnail'] = '/media/' . $fileName;
        } elseif ($request->filled('thumbnail') && is_string($request->thumbnail)) {
            $data['thumbnail'] = $request->thumbnail;
        }

        if ($request->hasFile('zip_file')) {
            $file = $request->file('zip_file');
            $fileName = time() . '_' . $file->getClientOriginalName();
            $file->move(public_path('media'), $fileName);
            $data['zip_file'] = '/media/' . $fileName;
        } elseif ($request->filled('zip_file') && is_string($request->zip_file)) {
            $data['zip_file'] = $request->zip_file;
        }

        if ($request->hasFile('screenshots')) {
            $screenshotPaths = [];
            foreach ($request->file('screenshots') as $screenshot) {
                $fileName = time() . '_' . $screenshot->getClientOriginalName();
                $screenshot->move(public_path('media'), $fileName);
                $screenshotPaths[] = '/media/' . $fileName;
            }
            $data['screenshots'] = $screenshotPaths;
        } elseif ($request->has('screenshots') && is_array($request->screenshots)) {
            $screenshotPaths = [];
            foreach ($request->screenshots as $screenshot) {
                if (is_string($screenshot)) {
                    $screenshotPaths[] = $screenshot;
                }
            }
            $data['screenshots'] = $screenshotPaths;
        }

        $template = CloudTemplate::create($data);

        return redirect()->back()->with('success', 'Template berhasil diunggah.');
    }

    public function edit($id)
    {
        $template = CloudTemplate::findOrFail($id);
        return view('template-cloud-host::edit', compact('template'));
    }

    public function update(Request $request, $id)
    {
        $template = CloudTemplate::findOrFail($id);
        $rules = [
            'name' => 'required|string|max:255',
            'type' => 'required|in:template,plugin',
            'slug' => 'required|string|max:255|unique:cloud_templates,slug,' . $template->id,
            'category' => 'nullable|string|max:255',
        ];

        if ($request->hasFile('thumbnail')) {
            $rules['thumbnail'] = 'nullable|image';
        } else {
            $rules['thumbnail'] = 'nullable|string';
        }

        if ($request->hasFile('zip_file')) {
            $rules['zip_file'] = 'nullable|file|mimes:zip';
        } else {
            $rules['zip_file'] = 'nullable|string';
        }

        if ($request->hasFile('screenshots')) {
            $rules['screenshots.*'] = 'nullable|image';
        } else {
            $rules['screenshots.*'] = 'nullable|string';
        }

        $request->validate($rules);

        $data = [
            'name' => $request->name,
            'type' => $request->type,
            'slug' => $request->slug,
            'category' => $request->category,
            'version' => $request->version,
            'description' => $request->description,
            'author' => $request->author,
            'is_premium' => $request->has('is_premium') ? true : false,
            'price' => $request->price ?? 0,
            'discount_price' => $request->discount_price ?? 0,
            'demo_url' => $request->demo_url,
        ];

        if ($request->hasFile('thumbnail')) {
            $file = $request->file('thumbnail');
            $fileName = time() . '_' . $file->getClientOriginalName();
            $file->move(public_path('media'), $fileName);
            $data['thumbnail'] = '/media/' . $fileName;
        } elseif ($request->filled('thumbnail') && is_string($request->thumbnail)) {
            $data['thumbnail'] = $request->thumbnail;
        }

        if ($request->hasFile('zip_file')) {
            $file = $request->file('zip_file');
            $fileName = time() . '_' . $file->getClientOriginalName();
            $file->move(public_path('media'), $fileName);
            $data['zip_file'] = '/media/' . $fileName;
        } elseif ($request->filled('zip_file') && is_string($request->zip_file)) {
            $data['zip_file'] = $request->zip_file;
        }

        if ($request->hasFile('screenshots')) {
            $screenshotPaths = [];
            foreach ($request->file('screenshots') as $screenshot) {
                $fileName = time() . '_' . $screenshot->getClientOriginalName();
                $screenshot->move(public_path('media'), $fileName);
                $screenshotPaths[] = '/media/' . $fileName;
            }
            $data['screenshots'] = $screenshotPaths;
        } elseif ($request->has('screenshots') && is_array($request->screenshots)) {
            $screenshotPaths = [];
            foreach ($request->screenshots as $screenshot) {
                if (is_string($screenshot)) {
                    $screenshotPaths[] = $screenshot;
                }
            }
            $data['screenshots'] = $screenshotPaths;
        } elseif ($request->has('remove_screenshots')) {
            $data['screenshots'] = null;
        }

        $template->update($data);

        return redirect()->route('template-cloud-host.index')->with('success', 'Template berhasil diupdate.');
    }

    public function destroy($id)
    {
        $template = CloudTemplate::findOrFail($id);
        $template->delete();

        return redirect()->back()->with('success', 'Template berhasil dihapus.');
    }

    public function history($id)
    {
        $template = CloudTemplate::findOrFail($id);
        $purchases = $template->purchases()->with('client')->orderBy('created_at', 'desc')->get();
        return view('template-cloud-host::history', compact('template', 'purchases'));
    }

    public function toggleActive($id)
    {
        $template = CloudTemplate::findOrFail($id);
        $template->update(['is_active' => !$template->is_active]);
        return redirect()->back()->with('success', 'Status template berhasil diubah.');
    }

    public function verifyPurchase(Request $request)
    {
        $apiKey = $request->input('api_key');
        $slug = $request->input('slug');

        if (!$apiKey || !$slug) {
            return response()->json(['valid' => false, 'error' => 'API Key and Slug required'], 400);
        }

        $client = \App\Models\Plugins\TemplateCloudHost\CloudClient::where('api_key', $apiKey)->where('is_active', true)->first();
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

        $hasPurchased = \App\Models\Plugins\TemplateCloudHost\CloudPurchase::where('cloud_client_id', $client->id)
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
        $client = \App\Models\Plugins\TemplateCloudHost\CloudClient::where('api_key', $apiKey)->where('is_active', true)->first();
        if (!$client) {
            return response()->json(['error' => 'Unauthorized or API Key inactive'], 401);
        }

        $query = CloudTemplate::with('files')->where('is_active', true);

        if ($request->has('type') && $request->type) {
            $query->where('type', $request->type);
        } else {
            $query->where('type', 'template');
        }

        if ($request->has('category') && $request->category) {
            $query->where('category', $request->category);
        }

        if ($request->has('search') && $request->search) {
            $query->where(function ($q) use ($request) {
                $q->where('name', 'like', '%' . $request->search . '%')
                    ->orWhere('description', 'like', '%' . $request->search . '%');
            });
        }

        $templates = $query->get()->map(function ($template) use ($apiKey, $client) {
            $isPurchased = false;
            if ($template->is_premium) {
                $purchase = \App\Models\Plugins\TemplateCloudHost\CloudPurchase::where('cloud_client_id', $client->id)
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
                'category' => $template->category,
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
        $client = \App\Models\Plugins\TemplateCloudHost\CloudClient::where('api_key', $apiKey)->where('is_active', true)->first();
        if (!$client) {
            return response()->json(['error' => 'Unauthorized or API Key inactive'], 401);
        }

        $template = CloudTemplate::with('files')->where('id', $id)->where('is_active', true)->first();
        if (!$template) {
            return response()->json(['error' => 'Template not found'], 404);
        }

        $isPurchased = false;
        if ($template->is_premium) {
            $purchase = \App\Models\Plugins\TemplateCloudHost\CloudPurchase::where('cloud_client_id', $client->id)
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
            'category' => $template->category,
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
        $client = \App\Models\Plugins\TemplateCloudHost\CloudClient::where('api_key', $apiKey)->where('is_active', true)->first();
        if (!$client) {
            return response()->json(['error' => 'Unauthorized or API Key inactive'], 401);
        }

        $template = CloudTemplate::findOrFail($id);
        if (!$template->is_active) {
            return response()->json(['error' => 'Template not found or inactive'], 404);
        }

        if ($template->is_premium) {
            $purchase = \App\Models\Plugins\TemplateCloudHost\CloudPurchase::where('cloud_client_id', $client->id)
                ->where('cloud_template_id', $template->id)
                ->where('status', 'paid')
                ->first();

            if (!$purchase) {
                return response()->json(['error' => 'Payment required to download this premium template'], 402);
            }
        }

        // Handle URL based files (if it's an external link)
        if ($template->zip_file && str_starts_with($template->zip_file, 'http')) {
            return redirect($template->zip_file);
        }

        $zipFile = $template->zip_file;

        if ($zipFile) {
            $filePath = media($zipFile)->path();
            $fileName = $template->name . '-v' . $template->version . '.zip';
            
            // Check if file exists via Fileable media
            if ($filePath && file_exists($filePath)) {
                return response()->download($filePath, $fileName);
            }
        }

        // Fallback for older uploads that used move() directly instead of Fileable trait
        if ($template->zip_file) {
            $fallbackPath = public_path(ltrim($template->zip_file, '/'));
            if (file_exists($fallbackPath)) {
                return response()->download($fallbackPath, $template->slug . '-v' . $template->version . '.zip');
            }
        }

        return response()->json(['error' => 'File not found in database or disk'], 404);
    }

    public function registerClient(Request $request)
    {
        $request->validate([
            'domain' => 'required|string',
        ]);

        $domain = $request->domain;
        $client = \App\Models\Plugins\TemplateCloudHost\CloudClient::where('domain', $domain)->first();

        if (!$client) {
            $client = \App\Models\Plugins\TemplateCloudHost\CloudClient::create([
                'domain' => $domain,
                'api_key' => \Illuminate\Support\Str::random(32),
                'server_ip' => $request->input('server_ip'),
                'php_version' => $request->input('php_version'),
                'os' => $request->input('os'),
                'user_agent' => $request->header('User-Agent'),
                'is_active' => true,
            ]);
        }

        return response()->json([
            'api_key' => $client->api_key,
            'message' => 'Registered successfully'
        ]);
    }

    public function clientsIndex()
    {
        $clients = \App\Models\Plugins\TemplateCloudHost\CloudClient::orderBy('created_at', 'desc')->get();
        return view('template-cloud-host::clients', compact('clients'));
    }

    public function toggleClient($id)
    {
        $client = \App\Models\Plugins\TemplateCloudHost\CloudClient::findOrFail($id);
        $client->update(['is_active' => !$client->is_active]);
        return redirect()->back()->with('success', 'Status klien berhasil diubah.');
    }

    public function destroyClient($id)
    {
        $client = \App\Models\Plugins\TemplateCloudHost\CloudClient::findOrFail($id);
        $client->delete();
        return redirect()->back()->with('success', 'Klien berhasil dihapus.');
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

        $client = \App\Models\Plugins\TemplateCloudHost\CloudClient::where('api_key', $apiKey)->where('is_active', true)->first();
        if (!$client) {
            abort(401, 'Unauthorized or API Key inactive');
        }

        $template = CloudTemplate::findOrFail($id);
        if (!$template->is_premium) {
            return redirect($client->domain . '/admin_path/appearance/template-store')->with('success', 'Template ini gratis.');
        }

        $returnUrl = $request->query('return_url', $client->domain . '/admin_path/appearance/template-store');

        // Check if already purchased
        $purchase = \App\Models\Plugins\TemplateCloudHost\CloudPurchase::where('cloud_client_id', $client->id)
            ->where('cloud_template_id', $template->id)
            ->first();

        // If exists and pending, let's proactively check status from Midtrans
        if ($purchase && $purchase->status === 'pending' && $purchase->order_id) {
            $serverKey = config('cloud.server_key');
            $isProduction = config('cloud.is_production');
            $statusUrl = $isProduction ? 'https://api.midtrans.com/v2/' . $purchase->order_id . '/status' : 'https://api.sandbox.midtrans.com/v2/' . $purchase->order_id . '/status';

            try {
                $statusResponse = \Illuminate\Support\Facades\Http::withBasicAuth($serverKey, '')->get($statusUrl);
                if ($statusResponse->successful()) {
                    $statusData = $statusResponse->json();
                    if (isset($statusData['transaction_status']) && in_array($statusData['transaction_status'], ['capture', 'settlement'])) {
                        $purchase->status = 'paid';
                        $purchase->payment_method = $statusData['payment_type'] ?? null;
                        $purchase->save();
                    }
                }
            } catch (\Exception $e) {
                // Ignore API fetch errors during page load
            }
        }

        if ($purchase && $purchase->status === 'paid') {
            return redirect($returnUrl)->with('success', 'Template sudah dibeli.');
        }

        // Find existing pending purchase or create new
        $finalPrice = ($template->discount_price > 0) ? $template->discount_price : $template->price;

        if (!$purchase) {
            $purchase = \App\Models\Plugins\TemplateCloudHost\CloudPurchase::create([
                'cloud_client_id' => $client->id,
                'cloud_template_id' => $template->id,
                'status' => 'pending',
                'amount' => $finalPrice,
                'order_id' => 'TPL-' . $client->id . '-' . time()
            ]);
        }

        // Generate Snap Token if not exists
        if (strlen($purchase->order_id) > 50) {
            $purchase->order_id = 'TPL-' . $client->id . '-' . time();
            $purchase->save();
        }

        if (!$purchase->snap_token) {
            $serverKey = config('cloud.server_key');
            $isProduction = config('cloud.is_production');
            $baseUrl = $isProduction ? 'https://app.midtrans.com/snap/v1/transactions' : 'https://app.sandbox.midtrans.com/snap/v1/transactions';

            $response = \Illuminate\Support\Facades\Http::withBasicAuth($serverKey, '')
                ->post($baseUrl, [
                    'transaction_details' => [
                        'order_id' => $purchase->order_id,
                        'gross_amount' => $purchase->amount,
                    ],
                    'customer_details' => [
                        'first_name' => $client->domain,
                        'email' => 'client@' . $client->domain,
                    ],
                    'item_details' => [
                        [
                            'id' => $template->id,
                            'price' => $finalPrice,
                            'quantity' => 1,
                            'name' => ucfirst($template->type) . ': ' . substr($template->name, 0, 30)
                        ]
                    ]
                ]);

            if ($response->successful()) {
                $purchase->snap_token = $response->json('token');
                $purchase->save();
            } else {
                abort(500, 'Gagal terhubung ke Midtrans: ' . $response->body());
            }
        }

        $isProduction = config('cloud.is_production');
        $snapUrl = $isProduction ? 'https://app.midtrans.com/snap/snap.js' : 'https://app.sandbox.midtrans.com/snap/snap.js';
        $clientKey = config('cloud.client_key');

        return view('template-cloud-host::checkout', compact('template', 'purchase', 'client', 'snapUrl', 'clientKey', 'returnUrl'));
    }

    public function midtransCallback(Request $request)
    {
        $serverKey = config('cloud.server_key');
        $hashed = hash('sha512', $request->order_id . $request->status_code . $request->gross_amount . $serverKey);

        if ($hashed !== $request->signature_key) {
            return response()->json(['message' => 'Invalid signature'], 403);
        }

        $purchase = \App\Models\Plugins\TemplateCloudHost\CloudPurchase::where('order_id', $request->order_id)->first();
        if (!$purchase) {
            return response()->json(['message' => 'Order not found'], 404);
        }

        if ($request->transaction_status == 'capture' || $request->transaction_status == 'settlement') {
            $purchase->status = 'paid';
            $purchase->payment_method = $request->payment_type;
            $purchase->save();
        } else if ($request->transaction_status == 'cancel' || $request->transaction_status == 'deny' || $request->transaction_status == 'expire') {
            $purchase->status = 'failed';
            $purchase->save();
        }

        return response()->json(['message' => 'Success']);
    }

    public function fetchCategoriesApi(Request $request)
    {
        $apiKey = $request->api_key;
        $client = \App\Models\Plugins\TemplateCloudHost\CloudClient::where('api_key', $apiKey)->where('is_active', true)->first();

        if (!$client) {
            return response()->json(['error' => 'Invalid or inactive API Key'], 401);
        }

        $type = $request->type ?? 'template';

        $categories = \App\Models\Plugins\TemplateCloudHost\CloudTemplate::where('type', $type)
            ->whereNotNull('category')
            ->where('category', '!=', '')
            ->distinct()
            ->pluck('category');

        // Because category can be comma separated, we might want to just return distinct strings directly.
        // If users input single categories per product, pluck is fine. 
        // If they enter "Desa, Sekolah", we split them and return unique.
        $parsedCategories = collect();
        foreach ($categories as $cat) {
            $parts = explode(',', $cat);
            foreach ($parts as $part) {
                $trimmed = trim($part);
                if (!empty($trimmed)) {
                    $parsedCategories->push($trimmed);
                }
            }
        }

        return response()->json($parsedCategories->unique()->values()->toArray());
    }
}
