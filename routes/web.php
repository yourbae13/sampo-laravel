<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

use App\Http\Controllers\AuthController;

use App\Http\Controllers\AboutController;
use App\Http\Controllers\BeritaController;
use App\Http\Controllers\UlasKamiController;


use App\Http\Controllers\Pengguna\HomeController;
use App\Http\Controllers\Pengguna\PemesananController;
use App\Http\Controllers\Pengguna\PembayaranController;
use App\Http\Controllers\Pengguna\RiwayatController;
use App\Http\Controllers\Pengguna\UlasanController;
use App\Http\Controllers\Pengguna\ProfilController;
use App\Http\Controllers\Pengguna\ETiketController;
use App\Http\Controllers\Pengguna\WisataController as PenggunaWisataController;

use App\Http\Controllers\Pengelola\DashboardController;
use App\Http\Controllers\Pengelola\WisataController as PengelolaWisataController;
use App\Http\Controllers\Pengelola\AnalisisTrenController;
use App\Http\Controllers\Pengelola\VoucherController;

use App\Http\Controllers\Admin\DashboardController as AdminDashboardController;
use App\Http\Controllers\Admin\WisataController as AdminWisataController;
use App\Http\Controllers\Admin\PengelolaController as AdminPengelolaController;


// Halaman awal langsung ke login
Route::redirect('/', '/login');

// AUTH ROUTES
// Registrasi pengelola hanya lewat panel Admin (lihat route admin.pengelola.*)
Route::get('/register/pengelola', fn () => redirect('/login'));

Route::get('/register', [AuthController::class, 'daftarForm']);
Route::post('/register', [AuthController::class, 'registerPengguna']);
Route::get('/login', [AuthController::class, 'loginForm'])->name('login');
Route::post('/login', [AuthController::class, 'login']);
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

Route::get('/berita/{id}', [BeritaController::class, 'show'])
    ->name('berita.show');
Route::get('/tentang-kami', [AboutController::class, 'index'])->name('about');
Route::get('/ulas-kami', [UlasKamiController::class, 'index'])->name('review');
Route::post('/ulas-kami', [UlasKamiController::class, 'store'])->middleware('throttle:5,1')->name('review.store');
// PENGGUNA ROUTES
Route::prefix('pengguna')->name('pengguna.')->middleware(['auth:web'])->group(function () {
    Route::get('/home', [HomeController::class, 'index'])->name('home');
    Route::get('/wisata', [PenggunaWisataController::class, 'index'])->name('wisata.index');
    Route::get('/wisata/{id}', [PenggunaWisataController::class, 'show'])->whereNumber('id')->name('wisata.show');
    Route::get('/profil', [ProfilController::class, 'index'])->name('profil');
    Route::put('/profil', [ProfilController::class, 'update'])->name('profil.update');

    // Pemesanan hanya bisa dilakukan setelah profil lengkap
    Route::middleware('profil.lengkap')->group(function () {
        Route::get('/pemesanan/pesan-tiket', [PemesananController::class, 'pesanTiket'])->name('pemesanan.pesan_tiket');
        Route::post('/pemesanan/proses-pesan-tiket', [PemesananController::class, 'prosesPesanTiket'])->name('pemesanan.proses_pesan_tiket');
        Route::get('/pemesanan/isi-data', [PemesananController::class, 'isiDataPemesan'])->name('pemesanan.isi_data');
        Route::post('/pemesanan/simpan', [PemesananController::class, 'simpanPemesanan'])->name('pemesanan.simpan');
    });

   Route::get('/pembayaran', [PembayaranController::class, 'pembayaran'])->name('pembayaran'); // GET
    Route::post('/pembayaran', [PembayaranController::class, 'updateVoucher'])->name('pembayaran.update'); // POST untuk update voucher
    Route::post('/pembayaran/proses', [PembayaranController::class, 'prosesPesanan'])->name('pembayaran.proses'); // POST untuk proses
    Route::get('/pembayaran/sukses', [PembayaranController::class, 'sukses'])->name('pembayaran.sukses'); // GET sukses
    Route::get('/riwayat', [RiwayatController::class, 'index'])->name('riwayat');
    Route::get('/e-tiket/{kode}', [ETiketController::class, 'show'])->name('etiket');
    Route::get('/ulasan/{id}', [UlasanController::class, 'index'])->name('ulasan.create');
    Route::post('/ulasan/{id}', [UlasanController::class, 'store'])->name('ulasan.store');
    Route::get('/ulasan/{id}/lihat', [UlasanController::class, 'show'])->name('ulasan.lihat');

});
// PENGELOLA ROUTES
Route::middleware('auth:pengelola')->prefix('pengelola')->name('pengelola.')->group(function () {
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');
    Route::get('/wisata', [PengelolaWisataController::class, 'index'])->name('wisata.index');
    Route::get('/wisata/create', [PengelolaWisataController::class, 'create'])->name('wisata.create');
    Route::post('/wisata', [PengelolaWisataController::class, 'store'])->name('wisata.store');
    Route::get('/wisata/{id}/edit', [PengelolaWisataController::class, 'edit'])->name('wisata.edit');
    Route::put('/wisata/{id}', [PengelolaWisataController::class, 'update'])->name('wisata.update');
    Route::delete('/wisata/{id}', [PengelolaWisataController::class, 'destroy'])->name('wisata.destroy');

    // Voucher
    Route::get('/wisata/{id}/voucher/create', [VoucherController::class, 'create'])->name('voucher.create');
    Route::post('/wisata/{id}/voucher', [VoucherController::class, 'store'])->name('voucher.store');
    Route::get('/voucher/{id}/edit', [VoucherController::class, 'edit'])->name('voucher.edit');
    Route::put('/voucher/{id}', [VoucherController::class, 'update'])->name('voucher.update');
    Route::delete('/voucher/{id}', [VoucherController::class, 'destroy'])->name('voucher.destroy');

    // Modul Analisis Tren Kunjungan (UC-02, UC-03, UC-04)
    Route::get('/analisis-tren', [AnalisisTrenController::class, 'index'])->name('analisis.index');
    // Alias tautan lama "Lihat Laporan Tiket"
    Route::get('/laporan-tiket', fn (Request $r) => redirect()->route('pengelola.analisis.index', $r->query()));
});

// ADMIN ROUTES 
Route::prefix('admin')->name('admin.')->middleware(['auth:admin'])->group(function () {
    Route::get('/dashboard', [AdminDashboardController::class, 'dashboard'])->name('dashboard');
    Route::get('/pengelola', [AdminPengelolaController::class, 'index'])->name('pengelola.index');
    Route::post('/pengelola', [AdminPengelolaController::class, 'store'])->name('pengelola.store');
    Route::get('/wisata/pending', [AdminWisataController::class, 'pendingWisata'])->name('wisata.pending');
    Route::get('/wisata/approved', [AdminWisataController::class, 'approvedWisata'])->name('wisata.approved');
    Route::get('/wisata/rejected', [AdminWisataController::class, 'rejectedWisata'])->name('wisata.rejected');
    Route::get('/wisata/{id}/detail', [AdminWisataController::class, 'getDetail'])->name('wisata.detail');
    Route::post('/wisata/{id}/approve', [AdminWisataController::class, 'approve'])->name('wisata.approve');
    Route::post('/wisata/{id}/reject', [AdminWisataController::class, 'reject'])->name('wisata.reject');
});