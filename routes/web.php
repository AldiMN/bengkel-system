<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\LaporanController;
use App\Http\Controllers\JadwalController;
use App\Http\Controllers\KendaraanController;
use App\Http\Controllers\InvoiceController;



// Redirect root ke login
Route::get('/', fn() => redirect()->route('login'));

// ── Auth ──────────────────────────────────────────────────────────────
Route::get('/login',  [AuthController::class, 'showLogin'])->name('login');
Route::post('/login', [AuthController::class, 'login'])->name('login.post');
Route::post('/logout',[AuthController::class, 'logout'])->name('logout');

// ── Protected Routes ──────────────────────────────────────────────────
Route::middleware(['auth'])->group(function () {

    // Dashboard
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');
    Route::prefix('laporan')->name('laporan.')->group(function () {
        Route::get('/harian',  [LaporanController::class, 'harian'])->name('harian');
        Route::get('/bulanan', [LaporanController::class, 'bulanan'])->name('bulanan');
        Route::get('/kpi',     [LaporanController::class, 'kpiHarian'])->name('kpi');
    });

    Route::prefix('jadwal')->name('jadwal.')->group(function () {
        Route::get('/',            [JadwalController::class, 'index'])->name('index');
        Route::post('/',           [JadwalController::class, 'store'])->name('store');
        Route::get('/{id}',        [JadwalController::class, 'show'])->name('show');
        Route::get('/{id}/edit',   [JadwalController::class, 'edit'])->name('edit');
        Route::put('/{id}',        [JadwalController::class, 'update'])->name('update');
        Route::delete('/{id}',     [JadwalController::class, 'destroy'])->name('destroy');

        // Quick actions (bisa AJAX)
        Route::patch('/{id}/status',         [JadwalController::class, 'updateStatus'])->name('update-status');
        Route::patch('/{id}/assign-mekanik', [JadwalController::class, 'assignMekanik'])->name('assign-mekanik');
        Route::patch('/{id}/bayar',          [JadwalController::class, 'tandaiBayar'])->name('bayar');

        // API KPI realtime
        Route::get('/api/kpi', [JadwalController::class, 'kpiRealtime'])->name('kpi');
    });

// ── Kendaraan / Pelanggan ──────────────────────────────────────
    Route::prefix('kendaraan')->name('kendaraan.')->group(function () {
        Route::post('/',          [KendaraanController::class, 'store'])->name('store');
        Route::put('/{id}',       [KendaraanController::class, 'update'])->name('update');
        Route::get('/search',     [KendaraanController::class, 'search'])->name('search');
    });
    
    Route::prefix('invoice')->name('invoice.')->group(function () {
        Route::get('/',              [InvoiceController::class, 'index'])->name('index');
        Route::get('/create',        [InvoiceController::class, 'create'])->name('create');   // ?jadwal_id=X
        Route::post('/',             [InvoiceController::class, 'store'])->name('store');
        Route::get('/{id}',          [InvoiceController::class, 'show'])->name('show');
        Route::get('/{id}/download', [InvoiceController::class, 'download'])->name('download');
        Route::get('/{id}/print',    [InvoiceController::class, 'print'])->name('print');
        Route::patch('/{id}/lunas',  [InvoiceController::class, 'tandaiLunas'])->name('lunas');
    });

    // ── Placeholder untuk modul berikutnya ──
    // Route::resource('jadwal',   JadwalController::class);
    // Route::resource('kendaraan',KendaraanController::class);
    // Route::resource('invoice',  InvoiceController::class);
    // Route::resource('sparepart',SparepartController::class);
    // Route::resource('mekanik',  MekanikController::class);
    // Route::get('laporan/harian',  [LaporanController::class, 'harian'])->name('laporan.harian');
    // Route::get('laporan/bulanan', [LaporanController::class, 'bulanan'])->name('laporan.bulanan');
    // Route::get('pengaturan',      [PengaturanController::class, 'index'])->name('pengaturan');
});
