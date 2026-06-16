<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\Product;

class DashboardController extends Controller
{
    public function index()
    {
        $stats = [
            'total_products' => Product::count(),
            'total_categories' => Category::count(),
            'available_products' => Product::where('status', true)->count(),
            'unavailable_products' => Product::where('status', false)->count(),
            'best_seller_products' => Product::where('is_best_seller', true)->count(),
        ];

        $latestProducts = Product::with('category')->latest()->take(6)->get();

        return view('admin.dashboard.index', compact('stats', 'latestProducts'));
    }
}
