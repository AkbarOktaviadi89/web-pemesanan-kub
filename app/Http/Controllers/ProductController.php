<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Product;
use Illuminate\Http\Request;

class ProductController extends Controller
{
    public function index(Request $request)
    {
        $query = Product::with('category')->withAvg('reviews', 'rating')->withCount('reviews')->active();

        // Search
        if ($request->filled('search')) {
            $query->search($request->search);
        }

        // Category filter
        if ($request->filled('category')) {
            $query->whereHas('category', function ($q) use ($request) {
                $q->where('slug', $request->category);
            });
        }

        // Price filter
        if ($request->filled('min_price')) {
            $query->whereRaw('(price / NULLIF(weight, 0) * 1000) >= ?', [(float) $request->min_price]);
        }
        if ($request->filled('max_price')) {
            $query->whereRaw('(price / NULLIF(weight, 0) * 1000) <= ?', [(float) $request->max_price]);
        }

        // Sorting
        switch ($request->get('sort', 'newest')) {
            case 'price_low':
                $query->orderByRaw('(price / NULLIF(weight, 0) * 1000) asc');
                break;
            case 'price_high':
                $query->orderByRaw('(price / NULLIF(weight, 0) * 1000) desc');
                break;
            case 'popular':
            case 'best_seller':
                $query->withCount('orderItems')->orderByDesc('order_items_count');
                break;
            default:
                $query->latest();
        }

        $products = $query->paginate(12);
        $categories = Category::active()->get();

        return view('customer.products.index', compact('products', 'categories'));
    }

    public function show($slug)
    {
        $product = Product::with('category')->with(['reviews.user'])->withAvg('reviews', 'rating')->withCount('reviews')
            ->where('slug', $slug)
            ->active()
            ->firstOrFail();

        $relatedProducts = Product::with('category')->withAvg('reviews', 'rating')->withCount('reviews')
            ->where('category_id', $product->category_id)
            ->where('id', '!=', $product->id)
            ->active()
            ->inStock()
            ->take(4)
            ->get();

        return view('customer.products.show', compact('product', 'relatedProducts'));
    }

    public function byCategory($slug)
    {
        $category = Category::where('slug', $slug)->active()->firstOrFail();

        $products = Product::with('category')
            ->where('category_id', $category->id)
            ->active()
            ->latest()
            ->paginate(12);

        $categories = Category::active()->get();

        return view('customer.products.index', compact('products', 'categories', 'category'));
    }
}
