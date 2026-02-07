<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\SearchController;
use App\Http\Controllers\Admin\UserController;
use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\Admin\LaporanController;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Pegawai\DashboardController as PegawaiDashboardController;
use App\Http\Controllers\Pegawai\DokumentasiController;
use App\Http\Controllers\Admin\KegiatanController as AdminKegiatanController;
use App\Http\Controllers\Pegawai\KegiatanController as PegawaiKegiatanController;

Route::get('/', function () {
    return redirect()->route('login');
});
Route::get('/login', [LoginController::class, 'showLogin'])->name('login');
Route::post('/login', [LoginController::class, 'login']);
Route::post('/logout', [LoginController::class, 'logout'])->name('logout');

Route::middleware(['auth'])->group(function () {
    Route::get('/search/live', [SearchController::class, 'live'])->name('search.live');
});

Route::middleware(['auth', 'role:admin'])
    ->prefix('admin')
    ->name('admin.')
    ->group(function () {

        Route::get('/dashboard', [DashboardController::class, 'index'])
            ->name('dashboard');

        // Pegawai
        Route::resource('pegawai', UserController::class);

        //Kegiatan
        Route::get('/kegiatan', [AdminKegiatanController::class, 'index'])
            ->name('kegiatan.index');

        Route::get('/kegiatan/{kegiatan}', [AdminKegiatanController::class, 'show'])
            ->name('kegiatan.show');

        //Laporan
        Route::get('/laporan', [LaporanController::class, 'index'])
            ->name('laporan.index');

        Route::get('/laporan/{user}', [LaporanController::class, 'show'])
            ->name('laporan.show');

        Route::post('admin/laporan/lock', [LaporanController::class,'lock'])
            ->name('laporan.lock');
        
        Route::post('admin/laporan/unlock', [LaporanController::class,'unlock'])
            ->name('laporan.unlock');

        Route::get('/laporan/{periode}/logs', [LaporanController::class, 'logs'])
            ->name('laporan.logs');

        Route::get('/admin/laporan/draft', [LaporanController::class, 'draft'])
            ->name('laporan.draft');
            
        Route::get('/admin/laporan/export', [LaporanController::class, 'exportPdf'])
            ->name('laporan.export');

        });

        Route::middleware(['auth', 'role:pegawai'])
        ->prefix('pegawai')
        ->name('pegawai.')
        ->group(function () {

            Route::get('/dashboard', [PegawaiDashboardController::class, 'index'])
            ->name('dashboard');

            Route::resource('kegiatan', PegawaiKegiatanController::class);
            Route::post('/kegiatan/{kegiatan}/dokumentasi', [DokumentasiController::class, 'store'])
            ->name('dokumentasi.store');

            Route::delete('/pegawai/dokumentasi/{id}',[DokumentasiController::class, 'destroy'])
            ->name('dokumentasi.destroy');

            Route::put('/pegawai/dokumentasi/{id}', [DokumentasiController::class, 'update'])
            ->name('dokumentasi.update');
        });

