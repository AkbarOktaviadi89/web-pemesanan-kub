<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Product;
use App\Models\Review;
use Illuminate\Http\Request;

class HomeController extends Controller
{
    public function index()
    {
        $featuredProducts = Product::with('category')
            ->active()
            ->featured()
            ->inStock()
            ->latest()
            ->take(8)
            ->get();

        if ($featuredProducts->isEmpty()) {
            $featuredProducts = Product::with('category')
                ->active()
                ->inStock()
                ->withCount('orderItems')
                ->orderByDesc('order_items_count')
                ->orderByDesc('created_at')
                ->take(8)
                ->get();
        }

        $categories = Category::active()->withCount('products')->get();

        $topReviews = Review::query()
            ->whereNotNull('comment')
            ->where('comment', '!=', '')
            ->with(['user', 'product'])
            ->orderByDesc('rating')
            ->orderByDesc('created_at')
            ->take(6)
            ->get();

        return view('customer.home', compact('featuredProducts', 'categories', 'topReviews'));
    }

    public function about()
    {
        return view('customer.about');
    }

    public function contact()
    {
        return view('customer.contact');
    }

    public function sendContact(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email',
            'subject' => 'required|string|max:255',
            'message' => 'required|string',
        ]);

        // Send email logic here

        return back()->with('success', 'Pesan Anda telah terkirim. Kami akan segera menghubungi Anda.');
    }
}
