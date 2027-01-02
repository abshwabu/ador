<?php

namespace App\Http\Controllers;

use App\Models\GalleryItem;
use App\Models\Product;
use App\Models\Setting;
use Illuminate\Http\Request;
use Illuminate\View\View;

class ProductController extends Controller
{
    public function index(Request $request): View
    {
        $settings = Setting::instance();
        $search = trim((string) $request->query('q', ''));
        $sort = (string) $request->query('sort', 'order');
        $activeCategory = trim((string) $request->query('category', ''));

        $query = Product::where('is_active', true);

        if ($activeCategory !== '') {
            $query->where('category', $activeCategory);
        }

        if ($search !== '') {
            $query->where(function ($builder) use ($search): void {
                $builder->where('title', 'like', '%'.$search.'%')
                    ->orWhere('description', 'like', '%'.$search.'%')
                    ->orWhere('category', 'like', '%'.$search.'%');
            });
        }

        if ($sort === 'alpha') {
            $query->orderBy('title');
        } else {
            $query->orderBy('sort_order');
        }

        $products = $query->get();
        $allProducts = Product::where('is_active', true)->orderBy('sort_order')->get();
        $categories = $allProducts->pluck('category')->filter()->unique()->values();

        return view('products.index', compact('settings', 'products', 'allProducts', 'categories', 'activeCategory', 'search', 'sort'));
    }

    public function show(Product $product): View
    {
        abort_unless($product->is_active, 404);

        $settings = Setting::instance();
        $allProducts = Product::where('is_active', true)->orderBy('sort_order')->get();
        $galleryItems = GalleryItem::where('is_active', true)->orderBy('sort_order')->get();

        return view('products.show', compact('settings', 'product', 'allProducts', 'galleryItems'));
    }
}
