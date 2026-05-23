<?php

namespace App\Http\Controllers;

use App\Models\Department;
use App\Models\Product;
use App\Models\Setting;
use Illuminate\Http\Request;

class FrontendController extends Controller
{
    public function index(Request $request)
    {
        $setting = Setting::first();
        $departments = Department::withCount('products')->get();
        
        $query = Product::with('department')->where('is_active', true);

        // Pencarian Teks
        if ($request->has('search') && $request->search != '') {
            $query->where('name', 'like', '%' . $request->search . '%')
                  ->orWhere('description', 'like', '%' . $request->search . '%');
        }

        // Filter Jurusan
        if ($request->has('department') && $request->department != '') {
            $query->whereHas('department', function($q) use ($request) {
                $q->where('slug', $request->department);
            });
        }

        $products = $query->latest()->paginate(6)->withQueryString();

        return view('frontend.index', compact('setting', 'departments', 'products'));
    }

    public function show($slug)
    {
        $setting = Setting::first();
        $product = Product::with('department')->where('slug', $slug)->where('is_active', true)->firstOrFail();
        return view('frontend.show', compact('setting', 'product'));
    }
}