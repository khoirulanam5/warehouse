<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\LoginController;
use App\Http\Controllers\Pimpinan\DashboardController as PimpinanDashboard;
use App\Http\Controllers\Pimpinan\ProfileController as PimpinanProfile;
use App\Http\Controllers\Pimpinan\TransaksiController as PimpinanTransaksi;
use App\Http\Controllers\Admin\DashboardController as AdminDashboard;
use App\Http\Controllers\Admin\ProfileController as AdminProfile;
use App\Http\Controllers\Admin\UserController;
use App\Http\Controllers\Admin\KategoriController;
use App\Http\Controllers\Admin\ProdukController;
use App\Http\Controllers\Admin\TransaksiController as AdminTransaksi;
use App\Http\Controllers\Petugas\DashboardController as PetugasDashboard;
use App\Http\Controllers\Petugas\ProfileController as PetugasProfile;
use App\Http\Controllers\Petugas\BarangMasukController;
use App\Http\Controllers\Petugas\BarangKeluarController;

Route::get('/', function () {
    return view('login');
});

// Authentikasi
Route::get('login', [LoginController::class, 'index'])->name('login');
Route::post('login', [LoginController::class, 'authenticate'])->name('auth');
Route::get('logout', [LoginController::class, 'logout'])->name('logout');

// Pimpinan
Route::middleware(['auth', 'role:Pimpinan'])->prefix('pimpinan')->group(function () {
    Route::get('dashboard', [PimpinanDashboard::class, 'index'])->name('pimpinan.dashboard');
    Route::get('profile', [PimpinanProfile::class, 'index'])->name('pimpinan.profile.index');
    Route::put('profile', [PimpinanProfile::class, 'update'])->name('pimpinan.profile.update');
    Route::get('transaksi', [PimpinanTransaksi::class, 'index'])->name('pimpinan.transaksi.index');
    Route::get('transaksi/print', [PimpinanTransaksi::class, 'print'])->name('transaksi.print');
});

// Admin
Route::middleware(['auth', 'role:Admin'])->prefix('admin')->group(function () {
    Route::get('dashboard', [AdminDashboard::class, 'index'])->name('admin.dashboard');
    Route::get('profile', [AdminProfile::class, 'index'])->name('admin.profile.index');
    Route::put('profile', [AdminProfile::class, 'update'])->name('admin.profile.update');
    Route::resource('user', UserController::class);
    Route::resource('kategori', KategoriController::class);
    Route::resource('produk', ProdukController::class);
    Route::get('transaksi', [AdminTransaksi::class, 'index'])->name('admin.transaksi.index');
});

// Petugas
Route::middleware(['auth', 'role:Petugas'])->prefix('petugas')->group(function () {
    Route::get('dashboard', [PetugasDashboard::class, 'index'])->name('petugas.dashboard');
    Route::get('profile', [PetugasProfile::class, 'index'])->name('petugas.profile.index');
    Route::put('profile', [PetugasProfile::class, 'update'])->name('petugas.profile.update');
    Route::resource('barangMasuk', BarangMasukController::class);
    Route::resource('barangKeluar', BarangKeluarController::class);
});
