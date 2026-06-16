<?php

namespace App\Http\Controllers\Frontend;

use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\Product;
use App\Models\Testimonial;

class HomeController extends Controller
{
    public function index()
    {
        $popularProducts = Product::query()
            ->active()
            ->with('category')
            ->where(function ($query) {
                $query->where('is_best_seller', true)
                    ->orWhere('is_recommended', true);
            })
            ->latest()
            ->take(6)
            ->get();

        $categories = Category::query()
            ->where('status', true)
            ->withCount(['products as active_products_count' => fn ($query) => $query->where('status', true)])
            ->orderBy('nama_kategori')
            ->get();

        $testimonials = Testimonial::query()
            ->where('status', true)
            ->latest()
            ->take(6)
            ->get();

        return view('frontend.pages.home', compact('popularProducts', 'categories', 'testimonials'));
    }

    public function about()
    {
        return view('frontend.pages.about');
    }

    public function contact()
    {
        return view('frontend.pages.contact');
    }
}
