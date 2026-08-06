<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Plugins\TemplateCloudHost\CloudTemplateController;
use Illuminate\Foundation\Http\Middleware\VerifyCsrfToken;
use Illuminate\Support\Facades\Config;

if (file_exists(__DIR__ . '/../config/cloud.php')) {
    Config::set('cloud', require __DIR__ . '/../config/cloud.php');
}

// Public API Routes
Route::post('api/register-client', [CloudTemplateController::class, 'registerClient'])
    ->withoutMiddleware([VerifyCsrfToken::class]);
Route::get('api/fetch-template.json', [CloudTemplateController::class, 'fetchApi']);
Route::get('api/fetch-categories.json', [CloudTemplateController::class, 'fetchCategoriesApi']);
Route::get('api/template/{id}.json', [CloudTemplateController::class, 'fetchTemplateDetailApi']);
Route::get('api/verify-purchase', [CloudTemplateController::class, 'verifyPurchase']);
Route::get('api/download-template/{payload}', [CloudTemplateController::class, 'downloadTemplate']);
Route::get('checkout/{payload}', [CloudTemplateController::class, 'checkoutPage']);
Route::post('api/midtrans-callback', [CloudTemplateController::class, 'midtransCallback'])
    ->withoutMiddleware([VerifyCsrfToken::class]);

// Admin Routes
add_route('admin', [
    'title' => 'Kelola Template Cloud',
    'name' => 'template-cloud-host.index',
    'icon' => 'fa-cloud-upload-alt',
    'path' => 'template-cloud-host',
    'method' => 'get',
    'function' => 'index',
    'controller' => CloudTemplateController::class,
    'show_in_sidebar' => true,
]);

add_route('admin', [
    'title' => 'Tambah Template Cloud',
    'name' => 'template-cloud-host.create',
    'icon' => 'fa-plus',
    'path' => 'template-cloud-host/create',
    'method' => 'get',
    'function' => 'create',
    'controller' => CloudTemplateController::class,
    'show_in_sidebar' => false,
]);

add_route('admin', [
    'title' => 'Simpan Template Cloud',
    'name' => 'template-cloud-host.store',
    'icon' => 'fa-save',
    'path' => 'template-cloud-host/store',
    'method' => 'post',
    'function' => 'store',
    'controller' => CloudTemplateController::class,
    'show_in_sidebar' => false,
]);

add_route('admin', [
    'title' => 'Edit Template Cloud',
    'name' => 'template-cloud-host.edit',
    'icon' => 'fa-edit',
    'path' => 'template-cloud-host/{id}/edit',
    'method' => 'get',
    'function' => 'edit',
    'controller' => CloudTemplateController::class,
    'show_in_sidebar' => false,
]);

add_route('admin', [
    'title' => 'Update Template Cloud',
    'name' => 'template-cloud-host.update',
    'icon' => 'fa-save',
    'path' => 'template-cloud-host/{id}/update',
    'method' => 'post',
    'function' => 'update',
    'controller' => CloudTemplateController::class,
    'show_in_sidebar' => false,
]);

add_route('admin', [
    'title' => 'History Pembelian Template Cloud',
    'name' => 'template-cloud-host.history',
    'icon' => 'fa-history',
    'path' => 'template-cloud-host/{id}/history',
    'method' => 'get',
    'function' => 'history',
    'controller' => CloudTemplateController::class,
    'show_in_sidebar' => false,
]);

add_route('admin', [
    'title' => 'Toggle Active Template Cloud',
    'name' => 'template-cloud-host.toggle',
    'icon' => 'fa-toggle-on',
    'path' => 'template-cloud-host/{id}/toggle',
    'method' => 'post',
    'function' => 'toggleActive',
    'controller' => CloudTemplateController::class,
    'show_in_sidebar' => false,
]);

add_route('admin', [
    'title' => 'Hapus Template Cloud',
    'name' => 'template-cloud-host.destroy',
    'icon' => 'fa-trash',
    'path' => 'template-cloud-host/{id}/destroy',
    'method' => 'delete',
    'function' => 'destroy',
    'controller' => CloudTemplateController::class,
    'show_in_sidebar' => false,
]);

add_route('admin', [
    'title' => 'Klien CMS',
    'name' => 'template-cloud-host.clients',
    'icon' => 'fa-users',
    'path' => 'template-cloud-host/clients',
    'method' => 'get',
    'function' => 'clientsIndex',
    'controller' => CloudTemplateController::class,
    'show_in_sidebar' => true,
]);

add_route('admin', [
    'title' => 'Toggle Active Klien CMS',
    'name' => 'template-cloud-host.clients.toggle',
    'icon' => 'fa-toggle-on',
    'path' => 'template-cloud-host/clients/{id}/toggle',
    'method' => 'post',
    'function' => 'toggleClient',
    'controller' => CloudTemplateController::class,
    'show_in_sidebar' => false,
]);

add_route('admin', [
    'title' => 'Hapus Klien CMS',
    'name' => 'template-cloud-host.clients.destroy',
    'icon' => 'fa-trash',
    'path' => 'template-cloud-host/clients/{id}/destroy',
    'method' => 'delete',
    'function' => 'destroyClient',
    'controller' => CloudTemplateController::class,
    'show_in_sidebar' => false,
]);
