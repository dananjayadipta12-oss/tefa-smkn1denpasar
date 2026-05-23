<?php

use App\Http\Controllers\FrontendController;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\DepartmentController;
use App\Http\Controllers\Admin\ProductController;
use App\Http\Controllers\Admin\SettingController;
use Illuminate\Support\Facades\Route;

// Rute Publik (Katalog Depan)
Route::get('/', [FrontendController::class, 'index'])->name('frontend.index');
Route::get('/product/{slug}', [FrontendController::class, 'show'])->name('frontend.show');

// Rute Dashboard Admin & CRUD (Terproteksi Auth Session)
Route::middleware(['auth'])->prefix('admin')->name('admin.')->group(function () {
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');
    
    // CRUD Jurusan
    Route::resource('departments', DepartmentController::class)->except(['show']);
    
    // CRUD Produk
    Route::resource('products', ProductController::class)->except(['show']);
    
    // Pengaturan Web
    Route::get('/settings', [SettingController::class, 'edit'])->name('settings.edit');
    Route::post('/settings', [SettingController::class, 'update'])->name('settings.update');
});

require __DIR__.'/auth.php';