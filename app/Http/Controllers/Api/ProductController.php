<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Product;
use Illuminate\Http\Request;

class ProductController extends Controller
{
   public function index()
{
    $products = Product::with('department')->where('is_active', true)->get();

    // Tambahkan domain ke link gambar agar Flutter bisa langsung menampilkan gambar
    $products->transform(function ($product) {
        if ($product->image) {
            $product->image = url('storage/' . $product->image);
        }
        return $product;
    });

    return response()->json([
        'status' => 'success',
        'message' => 'Data produk TeFa berhasil diambil',
        'data' => $products
    ], 200);
}
}