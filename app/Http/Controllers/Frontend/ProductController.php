<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\Product;
use Illuminate\Http\Request;

class ProductController extends Controller
{
    public function index(Request $request)
    {
        $products = Product::query()
            ->active()
            ->with('category')
            ->when($request->filled('search'), function ($query) use ($request) {
                $query->where('nama_produk', 'like', '%'.$request->search.'%');
            })
            ->when($request->filled('category'), function ($query) use ($request) {
                $query->whereHas('category', fn ($q) => $q->where('slug', $request->category));
            })
            ->when($request->filled('available'), function ($query) use ($request) {
                if ($request->available === '1') {
                    $query->where('status', true);
                }
            });

        match ($request->get('sort')) {
            'price_low' => $products->orderBy('harga'),
            'price_high' => $products->orderByDesc('harga'),
            'popular' => $products->orderByDesc('is_best_seller')->orderByDesc('is_recommended')->latest(),
            default => $products->latest(),
        };

        $products = $products->paginate(12)->withQueryString();
        $categories = Category::query()->where('status', true)->orderBy('nama_kategori')->get();

        return view('frontend.products.index', compact('products', 'categories'));
    }

    public function show(string $slug)
    {
        $product = Product::query()
            ->active()
            ->with('category')
            ->where('slug', $slug)
            ->firstOrFail();

        $recommendedProducts = Product::query()
            ->active()
            ->with('category')
            ->where('id', '!=', $product->id)
            ->where(function ($query) use ($product) {
                $query->where('kategori_id', $product->kategori_id)
                    ->orWhere('is_recommended', true)
                    ->orWhere('is_best_seller', true);
            })
            ->latest()
            ->take(4)
            ->get();

        return view('frontend.products.show', compact('product', 'recommendedProducts'));
    }
}
