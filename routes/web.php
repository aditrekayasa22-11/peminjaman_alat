<?php

use Illuminate\Support\Facades\Route;

use App\Http\Controllers\ProfileController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\AlatController;
use App\Http\Controllers\PeminjamanController;
use App\Http\Controllers\PengembalianController;
use App\Http\Controllers\KategoriController;
use App\Http\Controllers\AdminPageController;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
*/

// Halaman awal → Login
Route::get('/', function () {
    return redirect()->route('login');
});

// Semua halaman aplikasi harus login
Route::middleware(['auth', 'admin'])->group(function () {

    // =====================================================
    // DASHBOARD
    // =====================================================
    Route::get('/dashboard', [DashboardController::class, 'index'])
        ->name('dashboard');


    // =====================================================
    // DATA ALAT
    // =====================================================
    Route::resource('alat', AlatController::class)->only(['index', 'create', 'store', 'edit', 'update', 'destroy']);
    Route::get('/barcode', [AlatController::class, 'barcode'])->name('barcode.index');
    Route::resource('kategori', KategoriController::class)->only(['index', 'store', 'destroy']);
    Route::get('/transaksi', [PeminjamanController::class, 'index'])->name('transaksi.index');
    Route::get('/laporan', [AdminPageController::class, 'laporan'])->name('laporan.index');
    Route::get('/laporan/word', [AdminPageController::class, 'laporanWord'])->name('laporan.word');
    Route::get('/log-aktivitas', [AdminPageController::class, 'logAktivitas'])->name('log-aktivitas.index');
    Route::get('/pengaturan', [AdminPageController::class, 'pengaturan'])->name('pengaturan.index');


    // =====================================================
    // PEMINJAMAN
    // =====================================================
    Route::resource('peminjaman', PeminjamanController::class)->only(['index', 'create', 'store', 'destroy']);

    Route::get('/peminjaman/{id}/struk', [PeminjamanController::class, 'struk'])
        ->name('peminjaman.struk');

    // Update status peminjaman
    Route::patch(
        '/peminjaman/{id}/status',
        [PeminjamanController::class, 'updateStatus']
    )->name('peminjaman.status');


    // =====================================================
    // PENGEMBALIAN
    // =====================================================

    // Halaman pengembalian
    Route::get(
        '/pengembalian',
        [PengembalianController::class, 'index']
    )->name('pengembalian.index');

    // Proses mengembalikan alat
    Route::post(
        '/pengembalian/{id}',
        [PengembalianController::class, 'kembalikan']
    )->name('pengembalian.kembalikan');


    // =====================================================
    // PROFILE
    // =====================================================

    // Halaman edit profile
    Route::get(
        '/profile',
        [ProfileController::class, 'edit']
    )->name('profile.edit');

    // Update profile
    Route::patch(
        '/profile',
        [ProfileController::class, 'update']
    )->name('profile.update');

    // Hapus akun
    Route::delete(
        '/profile',
        [ProfileController::class, 'destroy']
    )->name('profile.destroy');

});


// =========================================================
// BREEZE AUTH
// =========================================================

require __DIR__ . '/auth.php';
