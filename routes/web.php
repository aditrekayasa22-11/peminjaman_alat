<?php

use Illuminate\Support\Facades\Route;

use App\Http\Controllers\ProfileController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\AlatController;
use App\Http\Controllers\PeminjamanController;
use App\Http\Controllers\PengembalianController;
use App\Http\Controllers\KategoriController;
use App\Http\Controllers\AdminPageController;
use App\Http\Controllers\UserManagementController;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
*/

// Halaman awal → Login
Route::get('/', function () {
    return redirect()->route('login');
});

Route::middleware(['auth', 'active'])->group(function () {

    // =====================================================
    // DASHBOARD
    // =====================================================
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');


    // =====================================================
    // DATA ALAT
    // =====================================================
    Route::get('/alat', [AlatController::class, 'index'])->name('alat.index');


    // =====================================================
    // PEMINJAMAN
    // =====================================================
    Route::get('/peminjaman', [PeminjamanController::class, 'index'])->name('peminjaman.index');
    Route::get('/peminjaman/create', [PeminjamanController::class, 'create'])->name('peminjaman.create')->middleware('role:peminjam');
    Route::post('/peminjaman', [PeminjamanController::class, 'store'])->name('peminjaman.store')->middleware('role:peminjam');

    Route::get('/peminjaman/{id}/struk', [PeminjamanController::class, 'struk'])
        ->name('peminjaman.struk');

    // Update status peminjaman
    Route::patch(
        '/peminjaman/{id}/status',
        [PeminjamanController::class, 'updateStatus']
    )->name('peminjaman.status')->middleware('role:petugas');


    // =====================================================
    // PENGEMBALIAN
    // =====================================================

    // Halaman pengembalian
    Route::get(
        '/pengembalian',
        [PengembalianController::class, 'index']
    )->name('pengembalian.index')->middleware('role:petugas');

    // Proses mengembalikan alat
    Route::post(
        '/pengembalian/{id}',
        [PengembalianController::class, 'kembalikan']
    )->name('pengembalian.kembalikan')->middleware('role:petugas');
    Route::patch('/pengembalian/{id}/pembayaran', [PengembalianController::class, 'tandaiLunas'])
        ->name('pengembalian.lunas')->middleware('role:petugas');

    Route::resource('alat', AlatController::class)->only(['create', 'store', 'edit', 'update', 'destroy'])->middleware('role:petugas');
    Route::get('/barcode', [AlatController::class, 'barcode'])->name('barcode.index')->middleware('role:petugas');
    Route::resource('kategori', KategoriController::class)->only(['index', 'store', 'destroy'])->middleware('role:admin');
    Route::get('/transaksi', [PeminjamanController::class, 'index'])->name('transaksi.index')->middleware('role:petugas');
    Route::get('/laporan', [AdminPageController::class, 'laporan'])->name('laporan.index')->middleware('role:admin');
    Route::get('/laporan/word', [AdminPageController::class, 'laporanWord'])->name('laporan.word')->middleware('role:admin');
    Route::get('/log-aktivitas', [AdminPageController::class, 'logAktivitas'])->name('log-aktivitas.index')->middleware('role:admin');
    Route::get('/pengaturan', [AdminPageController::class, 'pengaturan'])->name('pengaturan.index')->middleware('role:admin');
    Route::get('/pengguna', [UserManagementController::class, 'index'])->name('pengguna.index')->middleware('role:admin');
    Route::post('/pengguna', [UserManagementController::class, 'store'])->name('pengguna.store')->middleware('role:admin');
    Route::patch('/pengguna/{id}/role', [UserManagementController::class, 'updateRole'])->name('pengguna.role')->middleware('role:admin');
    Route::patch('/pengguna/{id}/status', [UserManagementController::class, 'toggleStatus'])->name('pengguna.status')->middleware('role:admin');
    Route::get('/backup', [AdminPageController::class, 'backup'])->name('backup.download')->middleware('role:admin');
    Route::get('/backup/restore', [AdminPageController::class, 'showRestore'])->name('backup.restore')->middleware('role:admin');
    Route::post('/backup/restore', [AdminPageController::class, 'restore'])->middleware('role:admin');
    Route::delete('/peminjaman/{id}', [PeminjamanController::class, 'destroy'])->name('peminjaman.destroy');
    Route::post('/peminjaman/{id}/perpanjang', [PeminjamanController::class, 'perpanjang'])->name('peminjaman.perpanjang')->middleware('role:peminjam');

    // =====================================================
    // PENGEMBALIAN PEMINJAM (own view & bayar denda)
    // =====================================================
    Route::get('/pengembalian-saya', [PeminjamanController::class, 'pengembalianSaya'])->name('pengembalian.saya')->middleware('role:peminjam');
    Route::patch('/pengembalian-saya/{id}/bayar', [PengembalianController::class, 'bayarDendaSaya'])->name('pengembalian.bayar-saya')->middleware('role:peminjam');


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
