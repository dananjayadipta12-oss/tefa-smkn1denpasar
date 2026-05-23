<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\ProductController;

// Endpoint untuk mengambil data produk TeFa (Bisa diakses Flutter/Postman)
Route::get('/products', [ProductController::class, 'index']);