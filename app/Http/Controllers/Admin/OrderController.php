<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Product;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class OrderController extends Controller
{
    public function index(Request $request)
    {
        $query = Order::with(['user', 'items']);

        if ($request->filled('channel')) {
            $query->where('channel', $request->channel);
        }

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        if ($request->filled('search')) {
            $query->where(function ($q) use ($request) {
                $q->where('order_number', 'like', "%{$request->search}%")
                    ->orWhere('customer_name', 'like', "%{$request->search}%")
                    ->orWhere('customer_phone', 'like', "%{$request->search}%")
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

    public function create()
    {
        $customers = User::query()
            ->where('role', 'customer')
            ->orderBy('name')
            ->get(['id', 'name', 'email', 'phone']);

        $products = Product::with('category')->active()->orderBy('name')->get();

        return view('admin.orders.create', compact('customers', 'products'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'customer_mode' => 'required|in:account,guest',
            'user_id' => 'nullable|exists:users,id',
            'customer_name' => 'nullable|string|max:255',
            'customer_phone' => 'nullable|string|max:30',
            'customer_email' => 'nullable|email|max:255',
            'payment_method' => 'required|in:cash,transfer',
            'mark_paid' => 'nullable',
            'payment_proof' => 'nullable|image|mimes:jpeg,png,jpg,webp|max:2048',
            'items' => 'required|array|min:1',
            'items.*.product_id' => 'required|integer|exists:products,id',
            'items.*.quantity' => 'required|integer|min:1',
            'notes' => 'nullable|string|max:500',
        ]);

        $user = null;
        $customerMode = (string) $request->input('customer_mode');
        if ($customerMode === 'account') {
            if (! $request->filled('user_id')) {
                return back()->withInput()->with('error', 'Pilih pelanggan');
            }
            $user = User::findOrFail((int) $request->user_id);
        } else {
            if (! $request->filled('customer_name') || ! $request->filled('customer_phone')) {
                return back()->withInput()->with('error', 'Nama dan nomor telepon pelanggan wajib diisi');
            }
        }

        $items = collect($request->input('items', []))
            ->filter(fn ($i) => is_array($i))
            ->values();

        $products = Product::whereIn('id', $items->pluck('product_id')->all())->get()->keyBy('id');
        if ($products->isEmpty()) {
            return back()->withInput()->with('error', 'Produk tidak valid');
        }

        foreach ($items as $item) {
            $product = $products->get((int) $item['product_id']);
            if (! $product) {
                return back()->withInput()->with('error', 'Produk tidak valid');
            }
            $qty = (int) $item['quantity'];
            if (! $product->isInStock($qty)) {
                return back()->withInput()->with('error', "Stok {$product->name} tidak mencukupi");
            }
        }

        try {
            DB::beginTransaction();

            $subtotal = 0;
            $discount = 0;
            foreach ($items as $item) {
                $product = $products->get((int) $item['product_id']);
                $qty = (int) $item['quantity'];
                $subtotal += $product->price_per_gram * $qty;
                $discount += ($product->price_per_gram - $product->discounted_price_per_gram) * $qty;
            }

            $total = $subtotal - $discount;

            $order = Order::create([
                'user_id' => $user?->id,
                'customer_name' => $customerMode === 'guest' ? $request->input('customer_name') : null,
                'customer_phone' => $customerMode === 'guest' ? $request->input('customer_phone') : null,
                'customer_email' => $customerMode === 'guest' ? $request->input('customer_email') : null,
                'subtotal' => $subtotal,
                'shipping_cost' => 0,
                'discount' => $discount,
                'total' => $total,
                'status' => Order::STATUS_PENDING,
                'channel' => 'offline',
                'payment_method' => $request->payment_method,
                'notes' => $request->input('notes'),
            ]);

            foreach ($items as $item) {
                $product = $products->get((int) $item['product_id']);
                $qty = (int) $item['quantity'];

                OrderItem::create([
                    'order_id' => $order->id,
                    'product_id' => $product->id,
                    'product_name' => $product->name,
                    'original_price' => $product->price_per_gram,
                    'discount_percent' => $product->discount_percent,
                    'price' => $product->discounted_price_per_gram,
                    'quantity' => $qty,
                    'subtotal' => $product->discounted_price_per_gram * $qty,
                ]);

                $product->decreaseStock($qty);
            }

            if ($request->payment_method === 'transfer' && $request->hasFile('payment_proof')) {
                $path = $request->file('payment_proof')->store('payment-proofs', 'public');
                $order->update([
                    'payment_proof_path' => $path,
                    'payment_proof_uploaded_at' => now(),
                ]);
            }

            $markPaid = $request->payment_method === 'cash' || (bool) $request->input('mark_paid');
            if ($markPaid) {
                $order->markAsPaid($request->payment_method);
            }

            DB::commit();

            return redirect()->route('admin.orders.show', $order)->with('success', 'Pesanan offline berhasil dibuat');
        } catch (\Exception $e) {
            DB::rollBack();

            return back()->withInput()->with('error', 'Terjadi kesalahan. Silakan coba lagi.');
        }
    }

    public function show(Order $order)
    {
        $order->load(['user', 'items.product', 'shippingAddress', 'paymentLogs']);

        return view('admin.orders.show', compact('order'));
    }

    public function confirmPayment(Request $request, Order $order)
    {
        if ($order->status !== Order::STATUS_PENDING) {
            return back()->with('error', 'Status tidak dapat dikonfirmasi');
        }

        $paymentMethod = $order->payment_method ?: 'transfer';
        $order->markAsPaid($paymentMethod);

        return back()->with('success', 'Pembayaran berhasil dikonfirmasi');
    }

    public function updateStatus(Request $request, Order $order)
    {
        $newStatus = $request->status;

        // Validate based on current status
        $allowedTransitions = [
            'pending' => ['paid', 'cancelled'],
            'paid' => ['processing', 'shipped', 'cancelled'],
            'processing' => ['shipped', 'cancelled'],
            'shipped' => ['completed'],
        ];

        $currentStatus = $order->status;

        if (! isset($allowedTransitions[$currentStatus]) || ! in_array($newStatus, $allowedTransitions[$currentStatus])) {
            return back()->with('error', 'Transisi status tidak valid');
        }

        switch ($newStatus) {
            case 'paid':
                $order->markAsPaid($order->payment_method);
                $message = 'Pembayaran dikonfirmasi';
                break;
            case 'processing':
                $order->markAsProcessing();
                $message = 'Pesanan sedang diproses';
                break;
            case 'shipped':
                $order->markAsShipped();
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
}
