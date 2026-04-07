<?php

namespace App\Http\Controllers\Customer;

use App\Http\Controllers\Controller;
use App\Models\OrderItem;
use App\Models\Review;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class ReviewController extends Controller
{
    public function store(Request $request)
    {
        $request->validate([
            'order_item_id' => 'required|integer|exists:order_items,id',
            'rating' => 'required|integer|min:1|max:5',
            'comment' => 'nullable|string|max:2000',
        ]);

        $orderItem = OrderItem::with(['order', 'product'])->findOrFail((int) $request->order_item_id);
        if ($orderItem->order->user_id !== Auth::id()) {
            abort(403);
        }

        if ($orderItem->order->status !== \App\Models\Order::STATUS_COMPLETED) {
            return back()->with('error', 'Penilaian hanya bisa diberikan setelah pesanan selesai');
        }

        if (Review::where('order_item_id', $orderItem->id)->exists()) {
            return back()->with('error', 'Produk ini sudah Anda nilai untuk pesanan ini');
        }

        Review::create([
            'product_id' => $orderItem->product_id,
            'user_id' => Auth::id(),
            'order_id' => $orderItem->order_id,
            'order_item_id' => $orderItem->id,
            'rating' => (int) $request->rating,
            'comment' => $request->input('comment'),
        ]);

        return back()->with('success', 'Terima kasih, penilaian Anda berhasil dikirim');
    }
}
