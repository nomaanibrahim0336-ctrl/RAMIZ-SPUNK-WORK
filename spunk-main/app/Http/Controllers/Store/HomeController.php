<?php

namespace App\Http\Controllers\Store;

use App\Http\Controllers\Controller;
use App\Models\Banner;
use App\Models\Category;
use App\Models\Product;
use Inertia\Inertia;
use Inertia\Response;

class HomeController extends Controller
{
    public function __invoke(): Response
    {
        return Inertia::render('store/Home', [
            'heroBanners' => Banner::where('type', 'hero')
                ->where('is_active', true)
                ->orderBy('sort_order')
                ->get(),
            'promoBanners' => Banner::where('type', 'promo')
                ->where('is_active', true)
                ->orderBy('sort_order')
                ->get(),
            'categories' => Category::all(),
            'featuredProducts' => Product::with('category')
                ->where('is_featured', true)
                ->limit(8)
                ->get(),
            'newProducts' => Product::with('category')
                ->where('is_new', true)
                ->limit(4)
                ->get(),
        ]);
    }
}
