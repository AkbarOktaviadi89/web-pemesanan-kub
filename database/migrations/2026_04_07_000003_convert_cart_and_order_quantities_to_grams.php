<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        if (DB::getDriverName() === 'mysql') {
            DB::statement('UPDATE cart_items ci JOIN products p ON p.id = ci.product_id SET ci.quantity = ci.quantity * p.weight');

            DB::statement('UPDATE order_items oi JOIN products p ON p.id = oi.product_id SET oi.original_price = COALESCE(oi.original_price, oi.price), oi.subtotal = COALESCE(oi.original_price, oi.price) * oi.quantity, oi.price = COALESCE(oi.original_price, oi.price) / p.weight, oi.quantity = oi.quantity * p.weight');

            return;
        }

        $cartItems = DB::table('cart_items')->select(['id', 'product_id', 'quantity'])->get();
        foreach ($cartItems as $item) {
            $weight = (int) DB::table('products')->where('id', $item->product_id)->value('weight');
            if ($weight <= 0) {
                continue;
            }
            DB::table('cart_items')->where('id', $item->id)->update([
                'quantity' => (int) $item->quantity * $weight,
            ]);
        }

        $orderItems = DB::table('order_items')->select(['id', 'product_id', 'price', 'quantity', 'original_price'])->get();
        foreach ($orderItems as $item) {
            $weight = (int) DB::table('products')->where('id', $item->product_id)->value('weight');
            if ($weight <= 0) {
                continue;
            }
            $originalPrice = (float) ($item->original_price ?? $item->price);
            $oldQty = (int) $item->quantity;
            $quantityGrams = $oldQty * $weight;
            $pricePerGram = $originalPrice / $weight;
            DB::table('order_items')->where('id', $item->id)->update([
                'original_price' => $originalPrice,
                'price' => $pricePerGram,
                'quantity' => $quantityGrams,
                'subtotal' => $originalPrice * $oldQty,
            ]);
        }
    }

    public function down(): void
    {
        if (DB::getDriverName() === 'mysql') {
            DB::statement('UPDATE cart_items ci JOIN products p ON p.id = ci.product_id SET ci.quantity = CEIL(ci.quantity / p.weight)');

            DB::statement('UPDATE order_items oi JOIN products p ON p.id = oi.product_id SET oi.quantity = CEIL(oi.quantity / p.weight), oi.price = COALESCE(oi.original_price, oi.price), oi.subtotal = COALESCE(oi.original_price, oi.price) * CEIL(oi.quantity / p.weight)');

            return;
        }

        $cartItems = DB::table('cart_items')->select(['id', 'product_id', 'quantity'])->get();
        foreach ($cartItems as $item) {
            $weight = (int) DB::table('products')->where('id', $item->product_id)->value('weight');
            if ($weight <= 0) {
                continue;
            }
            DB::table('cart_items')->where('id', $item->id)->update([
                'quantity' => (int) ceil(((int) $item->quantity) / $weight),
            ]);
        }

        $orderItems = DB::table('order_items')->select(['id', 'product_id', 'quantity', 'original_price', 'price'])->get();
        foreach ($orderItems as $item) {
            $weight = (int) DB::table('products')->where('id', $item->product_id)->value('weight');
            if ($weight <= 0) {
                continue;
            }
            $qtyUnits = (int) ceil(((int) $item->quantity) / $weight);
            $unitPrice = (float) ($item->original_price ?? $item->price);
            DB::table('order_items')->where('id', $item->id)->update([
                'quantity' => $qtyUnits,
                'price' => $unitPrice,
                'subtotal' => $unitPrice * $qtyUnits,
            ]);
        }
    }
};
