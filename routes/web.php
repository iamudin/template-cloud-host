<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Plugins\TemplateCloudHost\CloudTemplateController;
use App\Http\Controllers\Plugins\TemplateCloudHost\CloudAdminController;
use Illuminate\Foundation\Http\Middleware\VerifyCsrfToken;
use Illuminate\Support\Facades\Config;

if (file_exists(__DIR__ . '/../config/cloud.php')) {
    Config::set('cloud', require __DIR__ . '/../config/cloud.php');
}

// Public API Routes
Route::post('api/register-client', [CloudTemplateController::class, 'registerClient'])
    ->middleware('throttle:10,1')
    ->withoutMiddleware([VerifyCsrfToken::class]);
Route::get('api/fetch-template.json', [CloudTemplateController::class, 'fetchApi']);
Route::get('api/fetch-categories.json', [CloudTemplateController::class, 'fetchCategoriesApi']);
Route::get('api/template/{id}.json', [CloudTemplateController::class, 'fetchTemplateDetailApi']);
Route::get('api/verify-purchase', [CloudTemplateController::class, 'verifyPurchase']);
Route::get('api/download-template/{payload}', [CloudTemplateController::class, 'downloadTemplate']);
Route::get('checkout/{payload}', [CloudTemplateController::class, 'checkoutPage']);
Route::post('api/payment-callback', [CloudTemplateController::class, 'aulaaCallback'])
    ->withoutMiddleware([VerifyCsrfToken::class]);

// Halaman admin: [judul, nama rute, ikon, path, method, fungsi, tampil di menu samping]
foreach ([
    ['Produk Cloud', 'index', 'fa-cloud-upload-alt', '', 'get', 'index', true],
    ['Data Produk', 'data', 'fa-table', '/data', 'post', 'data', false],
    ['Tambah Produk', 'create', 'fa-plus', '/create', 'get', 'create', false],
    ['Simpan Produk', 'store', 'fa-save', '/store', 'post', 'store', false],
    ['Klien CMS', 'clients', 'fa-users', '/clients', 'get', 'clients', true],
    ['Data Klien', 'clients.data', 'fa-table', '/clients/data', 'post', 'clientsData', false],
    ['Ubah Status Klien', 'clients.toggle', 'fa-toggle-on', '/clients/{id}/toggle', 'post', 'toggleClient', false],
    ['Hapus Klien', 'clients.destroy', 'fa-trash', '/clients/{id}/destroy', 'delete', 'destroyClient', false],
    ['Riwayat', 'activity', 'fa-history', '/history', 'get', 'activity', true],
    ['Data Riwayat', 'activity.data', 'fa-table', '/history/data', 'post', 'activityData', false],
    ['Edit Produk', 'edit', 'fa-edit', '/{id}/edit', 'get', 'edit', false],
    ['Perbarui Produk', 'update', 'fa-save', '/{id}/update', 'post', 'update', false],
    ['Riwayat Produk', 'history', 'fa-history', '/{id}/history', 'get', 'history', false],
    ['Ubah Status Produk', 'toggle', 'fa-toggle-on', '/{id}/toggle', 'post', 'toggleActive', false],
    ['Hapus Produk', 'destroy', 'fa-trash', '/{id}/destroy', 'delete', 'destroy', false],
] as [$title, $name, $icon, $path, $method, $function, $inSidebar]) {
    add_route('admin', [
        'title' => $title,
        'name' => 'template-cloud-host.' . $name,
        'icon' => $icon,
        'path' => 'template-cloud-host' . $path,
        'method' => $method,
        'function' => $function,
        'controller' => CloudAdminController::class,
        'show_in_sidebar' => $inSidebar,
    ]);
}
