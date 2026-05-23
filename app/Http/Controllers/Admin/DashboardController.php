<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Department;
use App\Models\Product;

class DashboardController extends Controller
{
    public function index()
    {
        $totalDepartments = Department::count();
        $totalProducts = Product::count();
        $totalBarang = Product::where('type', 'barang')->count();
        $totalJasa = Product::where('type', 'jasa')->count();

        return view('admin.dashboard', compact('totalDepartments', 'totalProducts', 'totalBarang', 'totalJasa'));
    }
}