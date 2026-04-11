<?php

namespace App\Http\Controllers;

use App\Models\Cart;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\ShippingAddress;
use App\Services\XenditService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Storage;

class CheckoutController extends Controller
{
    protected XenditService $xenditService;

    public function __construct(XenditService $xenditService)
    {
        $this->xenditService = $xenditService;
    }

    public function index()
    {
        $cart = Cart::where('user_id', Auth::id())->first();

        if (! $cart || $cart->items->isEmpty()) {
            return redirect()->route('cart.index')
                ->with('error', 'Keranjang belanja Anda kosong');
        }

        $requestedItemIds = collect(request()->input('items', []))
            ->filter(fn ($id) => is_numeric($id))
            ->map(fn ($id) => (int) $id)
            ->values();

        $cartItemsQuery = $cart->items()->with('product');
        if ($requestedItemIds->isNotEmpty()) {
            $cartItemsQuery->whereIn('id', $requestedItemIds->all());
        }
        $cartItems = $cartItemsQuery->get();

        if ($cartItems->isEmpty()) {
            return redirect()->route('cart.index')
                ->with('error', 'Pilih minimal 1 produk untuk checkout');
        }

        foreach ($cartItems as $item) {
            if (! $item->product->isInStock($item->quantity)) {
                return redirect()->route('cart.index')
                    ->with('error', "Stok {$item->product->name} tidak mencukupi");
            }
        }

        $subtotal = $cartItems->sum(fn ($item) => $item->product->price_per_gram * $item->quantity);
        $discount = $cartItems->sum(fn ($item) => ($item->product->price_per_gram - $item->product->discounted_price_per_gram) * $item->quantity);
        $totalWeight = $cartItems->sum(fn ($item) => $item->quantity);
        $shippingCost = $this->calculateShipping($totalWeight);
        $user = Auth::user();
        $savedAddresses = $this->getUserAddresses($user->address);

        return view('customer.checkout.index', compact(
            'cartItems',
            'subtotal',
            'discount',
            'totalWeight',
            'shippingCost',
            'user',
            'savedAddresses'
        ));
    }

    public function process(Request $request)
    {
        $request->validate([
            'address_mode' => 'required|in:saved,new',
            'address_key' => 'nullable|integer|min:0',
            'recipient_name' => 'nullable|string|max:255',
            'phone' => 'nullable|string|max:20',
            'address' => 'nullable|string|max:500',
            'city' => 'nullable|string|max:100',
            'province' => 'nullable|string|max:100',
            'postal_code' => 'nullable|string|max:10',
            'notes' => 'nullable|string|max:500',
            'payment_proof' => 'required|image|mimes:jpeg,png,jpg,webp|max:2048',
            'items' => 'required|array|min:1',
            'items.*' => 'integer',
        ]);

        $cart = Cart::where('user_id', Auth::id())->with('items.product')->first();

        if (! $cart || $cart->items->isEmpty()) {
            return redirect()->route('cart.index')->with('error', 'Keranjang belanja Anda kosong');
        }

        $selectedItemIds = collect($request->input('items', []))->map(fn ($id) => (int) $id)->values();
        $selectedItems = $cart->items->whereIn('id', $selectedItemIds->all())->values();
        if ($selectedItems->isEmpty()) {
            return redirect()->route('cart.index')->with('error', 'Pilih minimal 1 produk untuk checkout');
        }

        foreach ($selectedItems as $item) {
            if (! $item->product->isInStock($item->quantity)) {
                return redirect()->route('cart.index')->with('error', "Stok {$item->product->name} tidak mencukupi");
            }
        }

        $user = Auth::user();
        $addressPayload = $this->resolveCheckoutAddress($request, $user->address);
        if (! $addressPayload) {
            return back()->withInput()->with('error', 'Alamat pengiriman tidak valid');
        }

        try {
            DB::beginTransaction();

            $subtotal = $selectedItems->sum(fn ($item) => $item->product->price_per_gram * $item->quantity);
            $discount = $selectedItems->sum(fn ($item) => ($item->product->price_per_gram - $item->product->discounted_price_per_gram) * $item->quantity);
            $totalWeight = $selectedItems->sum(fn ($item) => $item->quantity);
            $shippingCost = $this->calculateShipping($totalWeight);
            $total = ($subtotal - $discount) + $shippingCost;

            $order = Order::create([
                'user_id' => Auth::id(),
                'subtotal' => $subtotal,
                'shipping_cost' => $shippingCost,
                'discount' => $discount,
                'total' => $total,
                'status' => Order::STATUS_PENDING,
                'channel' => 'online',
                'payment_method' => 'transfer',
                'notes' => $request->input('notes'),
            ]);

            foreach ($selectedItems as $item) {
                OrderItem::create([
                    'order_id' => $order->id,
                    'product_id' => $item->product_id,
                    'product_name' => $item->product->name,
                    'original_price' => $item->product->price_per_gram,
                    'discount_percent' => $item->product->discount_percent,
                    'price' => $item->product->discounted_price_per_gram,
                    'quantity' => $item->quantity,
                    'subtotal' => $item->product->discounted_price_per_gram * $item->quantity,
                ]);

                $item->product->decreaseStock($item->quantity);
            }

            ShippingAddress::create([
                'order_id' => $order->id,
                'recipient_name' => $addressPayload['recipient_name'],
                'phone' => $addressPayload['phone'],
                'address' => $addressPayload['address'],
                'city' => $addressPayload['city'],
                'province' => $addressPayload['province'],
                'postal_code' => $addressPayload['postal_code'],
            ]);

            $path = $request->file('payment_proof')->store('payment-proofs', 'public');
            $order->update([
                'payment_proof_path' => $path,
                'payment_proof_uploaded_at' => now(),
            ]);

            $cart->items()->whereIn('id', $selectedItemIds->all())->delete();

            DB::commit();

            return redirect()->route('customer.orders.show', $order)
                ->with('success', 'Pesanan berhasil dibuat. Menunggu verifikasi admin.');

        } catch (\Exception $e) {
            DB::rollBack();
            Log::error('Checkout Error', ['user_id' => Auth::id(), 'error' => $e->getMessage()]);

            if (isset($path) && $path) {
                Storage::disk('public')->delete($path);
            }

            return back()->withInput()->with('error', 'Terjadi kesalahan. Silakan coba lagi.');
        }
    }

    public function success(Order $order)
    {
        if ($order->user_id !== Auth::id()) {
            abort(403);
        }

        return view('customer.checkout.success', compact('order'));
    }

    public function failed(Order $order)
    {
        if ($order->user_id !== Auth::id()) {
            abort(403);
        }

        return view('customer.checkout.failed', compact('order'));
    }

    protected function calculateShipping(int $weightInGrams): float
    {
        $weightInKg = ceil($weightInGrams / 1000);
        $baseRate = 15000;
        $additionalRate = 5000;

        if ($weightInKg <= 1) {
            return $baseRate;
        }

        return $baseRate + (($weightInKg - 1) * $additionalRate);
    }

    protected function getUserAddresses($addressValue): array
    {
        if (! $addressValue) {
            return [];
        }

        $decoded = json_decode($addressValue, true);
        if (is_array($decoded)) {
            return array_values(array_filter($decoded, fn ($a) => is_array($a)));
        }

        return [];
    }

    protected function resolveCheckoutAddress(Request $request, $userAddressValue): ?array
    {
        if ($request->input('address_mode') === 'saved') {
            $addresses = $this->getUserAddresses($userAddressValue);
            $key = (int) $request->input('address_key', -1);
            if (! isset($addresses[$key])) {
                return null;
            }

            $address = $addresses[$key];
            $required = ['recipient_name', 'phone', 'address', 'city', 'province', 'postal_code'];
            foreach ($required as $field) {
                if (empty($address[$field])) {
                    return null;
                }
            }

            return [
                'recipient_name' => (string) $address['recipient_name'],
                'phone' => (string) $address['phone'],
                'address' => (string) $address['address'],
                'city' => (string) $address['city'],
                'province' => (string) $address['province'],
                'postal_code' => (string) $address['postal_code'],
            ];
        }

        $requiredFromRequest = ['recipient_name', 'phone', 'address', 'city', 'province', 'postal_code'];
        foreach ($requiredFromRequest as $field) {
            if (! $request->filled($field)) {
                return null;
            }
        }

        return [
            'recipient_name' => (string) $request->input('recipient_name'),
            'phone' => (string) $request->input('phone'),
            'address' => (string) $request->input('address'),
            'city' => (string) $request->input('city'),
            'province' => (string) $request->input('province'),
            'postal_code' => (string) $request->input('postal_code'),
        ];
    }
}
