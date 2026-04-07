<?php

namespace App\Http\Controllers;

use App\Models\Cart;
use App\Models\CartItem;
use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class CartController extends Controller
{
    public function index()
    {
        $cart = $this->getOrCreateCart();
        $cartItems = $cart->items()->with('product.category')->get();

        $subtotal = $cartItems->sum(function ($item) {
            return $item->product->discounted_price_per_gram * $item->quantity;
        });

        $totalWeight = $cartItems->sum(function ($item) {
            return $item->quantity;
        });

        return view('customer.cart.index', compact('cartItems', 'subtotal', 'totalWeight'));
    }

    public function add(Request $request, Product $product)
    {
        $request->validate([
            'unit' => 'nullable|in:gram,kg',
            'amount' => 'nullable|numeric|min:0.001|max:100000',
            'quantity' => 'nullable|integer|min:1|max:1000000',
        ]);

        $quantityGrams = $this->toGrams(
            $request->input('unit'),
            $request->input('amount'),
            $request->input('quantity'),
            (int) $product->weight
        );

        if (! $product->isInStock($quantityGrams)) {
            return back()->with('error', 'Stok produk tidak mencukupi');
        }

        $cart = $this->getOrCreateCart();
        $cartItem = $cart->items()->where('product_id', $product->id)->first();

        if ($cartItem) {
            $newQuantity = $cartItem->quantity + $quantityGrams;

            if (! $product->isInStock($newQuantity)) {
                return back()->with('error', 'Stok produk tidak mencukupi');
            }

            $cartItem->update(['quantity' => $newQuantity]);
        } else {
            $cart->items()->create([
                'product_id' => $product->id,
                'quantity' => $quantityGrams,
            ]);
        }

        if ($request->ajax()) {
            return response()->json([
                'success' => true,
                'message' => 'Produk berhasil ditambahkan ke keranjang',
                'cart_count' => $cart->items()->count(),
            ]);
        }

        return back()->with('success', 'Produk berhasil ditambahkan ke keranjang');
    }

    public function update(Request $request, CartItem $cartItem)
    {
        if ($cartItem->cart->user_id !== Auth::id()) {
            abort(403);
        }

        $request->validate([
            'unit' => 'required|in:gram,kg',
            'amount' => 'required|numeric|min:0.001|max:100000',
        ]);

        $quantityGrams = $this->toGrams($request->unit, $request->amount, null, (int) $cartItem->product->weight);

        if (! $cartItem->product->isInStock($quantityGrams)) {
            return back()->with('error', 'Stok produk tidak mencukupi');
        }

        $cartItem->update(['quantity' => $quantityGrams]);

        return back()->with('success', 'Keranjang berhasil diperbarui');
    }

    public function remove(CartItem $cartItem)
    {
        if ($cartItem->cart->user_id !== Auth::id()) {
            abort(403);
        }

        $cartItem->delete();

        return back()->with('success', 'Produk berhasil dihapus dari keranjang');
    }

    public function clear()
    {
        $cart = Cart::where('user_id', Auth::id())->first();

        if ($cart) {
            $cart->items()->delete();
        }

        return back()->with('success', 'Keranjang berhasil dikosongkan');
    }

    protected function getOrCreateCart(): Cart
    {
        return Cart::firstOrCreate(['user_id' => Auth::id()]);
    }

    protected function toGrams($unit, $amount, $fallbackQuantity, int $defaultGrams): int
    {
        if ($unit && $amount !== null) {
            $amountValue = (float) $amount;
            $grams = $unit === 'kg' ? $amountValue * 1000 : $amountValue;

            return max(1, (int) round($grams));
        }

        if ($fallbackQuantity !== null) {
            return max(1, (int) $fallbackQuantity);
        }

        return max(1, $defaultGrams);
    }
}
