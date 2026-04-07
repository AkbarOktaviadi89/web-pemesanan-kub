<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Order;
use Illuminate\Http\Request;

class OrderController extends Controller
{
    public function index(Request $request)
    {
        $query = Order::with(['user', 'items']);

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        if ($request->filled('search')) {
            $query->where(function ($q) use ($request) {
                $q->where('order_number', 'like', "%{$request->search}%")
                    ->orWhereHas('user', function ($q) use ($request) {
                        $q->where('name', 'like', "%{$request->search}%")
                            ->orWhere('email', 'like', "%{$request->search}%");
                    });
            });
        }

        $orders = $query->latest()->paginate(15);
        $statuses = Order::getStatuses();

        return view('admin.orders.index', compact('orders', 'statuses'));
    }

    public function show(Order $order)
    {
        $order->load(['user', 'items.product', 'shippingAddress', 'paymentLogs']);

        return view('admin.orders.show', compact('order'));
    }

    public function updateStatus(Request $request, Order $order)
    {
        $newStatus = $request->status;

        // Validate based on current status
        $allowedTransitions = [
            'paid' => ['processing', 'shipped', 'cancelled'],
            'processing' => ['shipped', 'cancelled'],
            'shipped' => ['completed'],
        ];

        $currentStatus = $order->status;

        if (! isset($allowedTransitions[$currentStatus]) || ! in_array($newStatus, $allowedTransitions[$currentStatus])) {
            return back()->with('error', 'Transisi status tidak valid');
        }

        switch ($newStatus) {
            case 'processing':
                $order->markAsProcessing();
                $message = 'Pesanan sedang diproses';
                break;
            case 'shipped':
                $request->validate(['tracking_number' => 'required|string|max:100']);
                $order->markAsShipped($request->tracking_number);
                $message = 'Pesanan telah dikirim';
                break;
            case 'completed':
                $order->markAsCompleted();
                $message = 'Pesanan selesai';
                break;
            case 'cancelled':
                $order->markAsCancelled();
                $message = 'Pesanan dibatalkan';
                break;
            default:
                return back()->with('error', 'Status tidak valid');
        }

        return back()->with('success', $message);
    }

    public function updateTracking(Request $request, Order $order)
    {
        $request->validate([
            'tracking_number' => 'required|string|max:100',
        ]);

        $order->update(['tracking_number' => $request->tracking_number]);

        return back()->with('success', 'Nomor resi berhasil diperbarui');
    }
}
