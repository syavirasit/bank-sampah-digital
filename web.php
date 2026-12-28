<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\JemputController;
use App\Http\Controllers\PenarikanController;
use App\Http\Controllers\Petugas;
use App\Http\Controllers\SetoranController;
use App\Http\Middleware\HanyaNasabah;
use App\Http\Middleware\HanyaPetugas;
use Illuminate\Support\Facades\Route;

// Tamu (belum login)
Route::middleware('guest')->group(function () {
    Route::get('/masuk', [AuthController::class, 'formMasuk'])->name('login');
    Route::post('/masuk', [AuthController::class, 'masuk'])->name('masuk');
    Route::get('/daftar', [AuthController::class, 'formDaftar'])->name('daftar');
    Route::post('/daftar', [AuthController::class, 'daftar'])->name('daftar.simpan');
});

Route::middleware('auth')->group(function () {
    Route::get('/', DashboardController::class)->name('dashboard');
    Route::post('/keluar', [AuthController::class, 'keluar'])->name('keluar');

    // Nasabah
    Route::middleware(HanyaNasabah::class)->group(function () {
        Route::resource('setoran', SetoranController::class)->only(['index', 'show']);
        Route::resource('jemput', JemputController::class)->only(['index', 'create', 'store', 'destroy'])
            ->parameters(['jemput' => 'jemput']);
        Route::resource('penarikan', PenarikanController::class)->only(['index', 'create', 'store']);
    });

    // Petugas
    Route::middleware(HanyaPetugas::class)->prefix('petugas')->name('petugas.')->group(function () {
        Route::resource('kategori-sampah', Petugas\KategoriSampahController::class)
            ->except('show')->parameters(['kategori-sampah' => 'kategori']);
        Route::resource('setoran', Petugas\SetoranController::class)->only(['index', 'create', 'store', 'show']);
        Route::get('/jemput', [Petugas\JemputController::class, 'index'])->name('jemput.index');
        Route::post('/jemput/{jemput}/jadwalkan', [Petugas\JemputController::class, 'jadwalkan'])->name('jemput.jadwalkan');
        Route::post('/jemput/{jemput}/batalkan', [Petugas\JemputController::class, 'batalkan'])->name('jemput.batalkan');
        Route::get('/penarikan', [Petugas\VerifikasiPenarikanController::class, 'index'])->name('penarikan.index');
        Route::post('/penarikan/{penarikan}/setujui', [Petugas\VerifikasiPenarikanController::class, 'setujui'])->name('penarikan.setujui');
        Route::post('/penarikan/{penarikan}/tolak', [Petugas\VerifikasiPenarikanController::class, 'tolak'])->name('penarikan.tolak');
        Route::get('/nasabah', [Petugas\NasabahController::class, 'index'])->name('nasabah.index');
    });
});
