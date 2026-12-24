<?php

use Illuminate\Support\Facades\Route;

use App\Http\Controllers\AuthController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\TanamanController;
use App\Http\Controllers\BeritaController;
use App\Http\Controllers\AdminPasswordController;
use App\Http\Controllers\AuditTrailController;


/*
|--------------------------------------------------------------------------
| HALAMAN PUBLIK
|--------------------------------------------------------------------------
*/

Route::get('/', [HomeController::class, 'main']);
Route::get('/tentang', [HomeController::class, 'tentang']);

Route::get('/tanaman/detail/{id_tanaman}', [TanamanController::class, 'detail']);
Route::get('/tanaman/kategori/{kategori}', [TanamanController::class, 'index']);

Route::get('/berita', [BeritaController::class, 'main']);
Route::get('/berita/{id}', [BeritaController::class, 'detail_berita']);


/*
|--------------------------------------------------------------------------
| LOGIN WEBSITE PUBLIK
|--------------------------------------------------------------------------
*/

Route::get('/login', [AuthController::class, 'login'])
    ->name('login');



// AUTHENTICATION ADMIN
Route::prefix('admin')->name('admin.')->group(function () {

    // Halaman login
    Route::get('/login', [AuthController::class, 'adminLogin'])
        ->name('login');

    // Proses login
    Route::post('/login', [AuthController::class, 'authenticateAdmin'])
        ->name('login.process');

});

// DASHBOARD ADMIN
Route::middleware(['auth', 'role:super_admin,admin'])
    ->prefix('admin')
    ->name('admin.')
    ->group(function () {

        // Dashboard
        Route::view('/dashboard', 'admin.dashboard')
            ->name('dashboard');


        // EXPORT HISTORY & AUDIT
        Route::get(
            '/history-audit/export',
            [AuditTrailController::class, 'export']
        )->name('history-audit.export');


        // HISTORY & AUDIT
        Route::get(
            '/history-audit',
            [AuditTrailController::class, 'index']
        )->name('history-audit');


        // LOG AKTIVITAS (PENGALIHAN KE TAB KEDUA)
        Route::get('/log-aktivitas', function () {

            return redirect()->route(
                'admin.history-audit',
                ['tab' => 'activity_log']
            );

        })->name('log-aktivitas');


        // PENGGUNA & HAK AKSES
        Route::view(
            '/pengguna-hak-akses',
            'admin.pengguna-hak-akses'
        )->name('pengguna-hak-akses');


        // LOGOUT
        Route::post(
            '/logout',
            [AuthController::class, 'adminLogout']
        )->name('logout');

    });

/*
|--------------------------------------------------------------------------
| FORGOT & RESET PASSWORD ADMIN
|--------------------------------------------------------------------------
*/

// Menampilkan halaman lupa password
Route::get(
    '/admin/forgot-password',
    [AdminPasswordController::class, 'showForgotPasswordForm']
)->name('password.request');


// Mengirim tautan reset melalui email
Route::post(
    '/admin/forgot-password',
    [AdminPasswordController::class, 'sendResetLink']
)->middleware('throttle:5,1')
 ->name('password.email');


// Menampilkan halaman password baru
Route::get(
    '/admin/reset-password/{token}',
    [AdminPasswordController::class, 'showResetPasswordForm']
)->name('password.reset');


// Menyimpan password baru
Route::post(
    '/admin/reset-password',
    [AdminPasswordController::class, 'resetPassword']
)->middleware('throttle:5,1')
 ->name('password.update');
