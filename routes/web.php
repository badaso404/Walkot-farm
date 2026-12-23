<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\BeritaController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\TanamanController;
use App\Http\Controllers\MasterDataController;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider within a group which
| contains the "web" middleware group. Now create something great!
|
*/

Route::get('/', [HomeController::class, 'main']);
Route::get('/tentang', [HomeController::class, 'tentang']);
Route::get('/tanaman/detail/{id_tanaman}', [TanamanController::class, 'detail']);
Route::get('/tanaman/kategori/{kategori}', [TanamanController::class, 'index']);
Route::get('/berita', [BeritaController::class, 'main']);
Route::get('/berita/{id}', [BeritaController::class, 'detail_berita']);
// Route::get('/login', [AuthController::class, 'login']);

Route::get('/master-data', function () {
    return view('master-data.menu');
})->name('master-data.index');

Route::prefix('master-data')->group(function () {
    foreach (['kecamatan', 'kelurahan', 'jenis-tanaman', 'satuan'] as $resource) {
        Route::get('/' . $resource, [MasterDataController::class, 'index'])
            ->defaults('resource', $resource)
            ->name('master-data.' . $resource . '.index');
        Route::get('/' . $resource . '/create', [MasterDataController::class, 'create'])
            ->defaults('resource', $resource)
            ->name('master-data.' . $resource . '.create');
        Route::post('/' . $resource, [MasterDataController::class, 'store'])
            ->defaults('resource', $resource)
            ->name('master-data.' . $resource . '.store');
        Route::get('/' . $resource . '/{id}', [MasterDataController::class, 'show'])
            ->defaults('resource', $resource)
            ->where('id', '[0-9]+')
            ->name('master-data.' . $resource . '.show');
        Route::get('/' . $resource . '/{id}/edit', [MasterDataController::class, 'edit'])
            ->defaults('resource', $resource)
            ->where('id', '[0-9]+')
            ->name('master-data.' . $resource . '.edit');
        Route::put('/' . $resource . '/{id}', [MasterDataController::class, 'update'])
            ->defaults('resource', $resource)
            ->where('id', '[0-9]+')
            ->name('master-data.' . $resource . '.update');
        Route::patch('/' . $resource . '/{id}/status', [MasterDataController::class, 'toggle'])
            ->defaults('resource', $resource)
            ->where('id', '[0-9]+')
            ->name('master-data.' . $resource . '.status');
        Route::delete('/' . $resource . '/{id}', [MasterDataController::class, 'destroy'])
            ->defaults('resource', $resource)
            ->where('id', '[0-9]+')
            ->name('master-data.' . $resource . '.destroy');
    }
});