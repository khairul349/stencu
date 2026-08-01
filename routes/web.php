<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\KategoriMenuController;
use App\Http\Controllers\MenuController;
use App\Http\Controllers\MejaController;
use App\Http\Controllers\BahanBakuController;
use App\Http\Controllers\PosController;
use App\Http\Controllers\TransaksiController;
use App\Http\Controllers\LaporanController;
use App\Http\Controllers\KaryawanController;
use App\Http\Controllers\MutasiStokController;


// Redirect root to login
Route::get('/', function () {
    return redirect()->route('login');
});

// Authentication Routes
Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
Route::post('/login', [AuthController::class, 'login'])->name('login.post');
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

// Protected Routes
Route::middleware(['auth'])->group(function () {
    
    // User Profile Settings
    Route::get('/profile', [AuthController::class, 'profile'])->name('profile');
    Route::post('/profile', [AuthController::class, 'updateProfile'])->name('profile.update');

    // Boss and Assistant Boss Dashboard & Management Group
    Route::middleware(['role:boss,assistant'])->group(function () {
        Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

        // Master Data CRUDs
        Route::resource('kategori', KategoriMenuController::class)->except(['create', 'show', 'edit']);
        Route::resource('menu', MenuController::class)->except(['create', 'show', 'edit']);
        Route::resource('meja', MejaController::class)->except(['create', 'show', 'edit']);
        Route::resource('bahan_baku', BahanBakuController::class)->except(['create', 'show', 'edit']);
        Route::resource('karyawan', KaryawanController::class)->except(['create', 'show', 'edit']);
        Route::resource('mutasi-stok', MutasiStokController::class);


        // Transactions History
        Route::get('/transaksi', [TransaksiController::class, 'index'])->name('transaksi.index');
        Route::get('/history-pendapatan', [TransaksiController::class, 'historyPendapatan'])->name('transaksi.history');
        Route::get('/history-bulanan', [TransaksiController::class, 'historyBulanan'])->name('transaksi.history_bulanan');

        // Sales Reports
        Route::get('/laporan', [LaporanController::class, 'index'])->name('laporan.index');
    });

    Route::middleware(['role:cashier'])->group(function () {
        Route::get('/pos', [PosController::class, 'index'])->name('pos');
        Route::post('/pos/checkout', [PosController::class, 'store'])->name('pos.store');
        Route::get('/pos/transaksi', [PosController::class, 'transaksiList'])->name('pos.transaksi');
        Route::get('/pos/transaksi/{id}/print', [PosController::class, 'printReceipt'])->name('pos.print');
        Route::post('/pos/transaksi/{id}/bayar', [PosController::class, 'finalizePayment'])->name('pos.bayar');
    });
});
