<?php

use App\Http\Controllers\ProfileController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\ObatController;
use App\Http\Controllers\PenjualanController;
use App\Http\Controllers\MutasiController;
use App\Http\Controllers\ReportController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\BackupController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

// Dashboard
Route::middleware(['auth', 'verified'])->group(function () {
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');
});

// Admin Routes
Route::middleware(['auth', 'verified', 'role:admin'])->prefix('admin')->name('admin.')->group(function () {
    // User Management
    Route::resource('users', UserController::class);
    
    // Master Data Obat
    Route::resource('obat', ObatController::class);
    
    // Penjualan - Admin
    Route::get('penjualan', [PenjualanController::class, 'indexAdmin'])->name('penjualan.indexAdmin');
    Route::get('penjualan/{id}', [PenjualanController::class, 'show'])->name('penjualan.show');
    Route::get('penjualan/{id}/print', [PenjualanController::class, 'print'])->name('penjualan.print');
    Route::delete('penjualan/{id}', [PenjualanController::class, 'destroy'])->name('penjualan.destroy');
    
    // Mutasi - Admin Only
    Route::resource('mutasi', MutasiController::class);
    
    // Reports - Admin
    Route::get('reports', [ReportController::class, 'index'])->name('reports.index');
    Route::get('reports/penjualan', [ReportController::class, 'penjualan'])->name('reports.penjualan');
    Route::get('reports/stok', [ReportController::class, 'stok'])->name('reports.stok');
    Route::get('reports/keuangan', [ReportController::class, 'keuangan'])->name('reports.keuangan');
    Route::get('reports/export-pdf', [ReportController::class, 'exportPdf'])->name('reports.export-pdf');
    Route::get('reports/export-excel', [ReportController::class, 'exportExcel'])->name('reports.export-excel');
    
    // Backup - Admin Only
    Route::resource('backup', BackupController::class, ['only' => ['index', 'store', 'destroy']]);
    Route::post('backup/{id}/restore', [BackupController::class, 'restore'])->name('backup.restore');
    Route::get('backup/{id}/download', [BackupController::class, 'download'])->name('backup.download');
});

// Kasir Routes
Route::middleware(['auth', 'verified', 'role:kasir'])->prefix('kasir')->name('kasir.')->group(function () {
    // Penjualan - Kasir
    Route::get('penjualan', [PenjualanController::class, 'indexKasir'])->name('penjualan.index');
    Route::get('penjualan/create', [PenjualanController::class, 'create'])->name('penjualan.create');
    Route::post('penjualan', [PenjualanController::class, 'store'])->name('penjualan.store');
    Route::get('penjualan/{id}', [PenjualanController::class, 'show'])->name('penjualan.show');
    Route::get('penjualan/{id}/print', [PenjualanController::class, 'print'])->name('penjualan.print');
    
    // Obat - Kasir Read Only
    Route::get('obat', [ObatController::class, 'indexKasir'])->name('obat.index');
    Route::get('obat/{id}', [ObatController::class, 'show'])->name('obat.show');
    
    // Reports - Kasir (Own sales only)
    Route::get('reports', [ReportController::class, 'indexKasir'])->name('reports.index');
    Route::get('reports/penjualan', [ReportController::class, 'penjualanKasir'])->name('reports.penjualan');
    Route::get('reports/export-pdf', [ReportController::class, 'exportPdfKasir'])->name('reports.export-pdf');
    Route::get('reports/export-excel', [ReportController::class, 'exportExcelKasir'])->name('reports.export-excel');
});

// Profile Routes
Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

require __DIR__.'/auth.php';