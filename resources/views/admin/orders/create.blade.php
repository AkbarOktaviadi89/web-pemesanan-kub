@extends('layouts.admin')
@section('title', 'Tambah Pesanan Offline - Admin')
@section('content')
@php
    $productsForJs = $products
        ->mapWithKeys(fn ($p) => [$p->id => ['image_url' => $p->image_url, 'name' => $p->name]])
        ->toArray();
@endphp
<div class="space-y-6">
    <div class="flex items-center justify-between">
        <a href="{{ route('admin.orders.index') }}" class="text-gray-600 hover:text-gray-900">← Kembali</a>
        <h1 class="text-2xl font-bold text-gray-900">Tambah Pesanan Offline</h1>
    </div>

    <form action="{{ route('admin.orders.store') }}" method="POST" enctype="multipart/form-data" class="grid lg:grid-cols-3 gap-6" x-data='{
        customerMode: @json(old("customer_mode", "guest")),
        products: @json($productsForJs),
        items: @json(old("items", [["product_id" => "", "quantity" => 100]])),
        addItem() { this.items.push({ product_id: "", quantity: 100 }); },
        removeItem(i) { if (this.items.length > 1) this.items.splice(i, 1); }
    }'> 
        @csrf
        <input type="hidden" name="customer_mode" :value="customerMode">

        <div class="lg:col-span-2 space-y-6">
            <div class="bg-white rounded-2xl shadow-sm p-6">
                <h2 class="font-semibold text-gray-900 mb-4">Produk</h2>

                <div class="space-y-4">
                    <template x-for="(item, idx) in items" :key="idx">
                        <div class="border border-gray-200 rounded-2xl p-4 bg-gray-50">
                            <div class="flex items-center justify-between gap-3">
                                <div class="font-semibold text-gray-900">Item <span x-text="idx + 1"></span></div>
                                <button type="button" @click="removeItem(idx)" class="text-sm font-semibold text-red-600 hover:text-red-700">Hapus</button>
                            </div>

                            <div class="mt-3 grid md:grid-cols-3 gap-3">
                                <div class="md:col-span-2">
                                    <label class="block text-sm font-medium text-gray-700 mb-1">Produk</label>
                                    <div class="flex items-center gap-3">
                                        <div class="w-14 h-14 rounded-xl overflow-hidden bg-white border border-gray-200 flex items-center justify-center flex-shrink-0">
                                            <template x-if="item.product_id && products[item.product_id] && products[item.product_id].image_url">
                                                <img :src="products[item.product_id].image_url" alt="Produk" class="w-full h-full object-cover">
                                            </template>
                                            <template x-if="!item.product_id || !products[item.product_id] || !products[item.product_id].image_url">
                                                <span class="text-2xl">🐟</span>
                                            </template>
                                        </div>
                                        <select class="w-full px-4 py-3 border border-gray-300 rounded-xl focus:ring-2 focus:ring-primary-500 bg-white" :name="`items[${idx}][product_id]`" x-model="item.product_id" required>
                                            <option value="">Pilih produk</option>
                                            @foreach($products as $product)
                                                <option value="{{ $product->id }}">{{ $product->name }} ({{ $product->category->name ?? '-' }})</option>
                                            @endforeach
                                        </select>
                                    </div>
                                </div>
                                <div>
                                    <label class="block text-sm font-medium text-gray-700 mb-1">Jumlah (gram)</label>
                                    <div class="flex flex-wrap gap-2 mb-2">
                                        <button type="button" @click="item.quantity = 100" class="px-3 py-1.5 rounded-full border text-xs font-semibold transition-colors" :class="Number(item.quantity) === 100 ? 'bg-primary-600 text-white border-primary-600' : 'bg-white text-gray-700 border-gray-200 hover:bg-gray-50'">100g</button>
                                        <button type="button" @click="item.quantity = 250" class="px-3 py-1.5 rounded-full border text-xs font-semibold transition-colors" :class="Number(item.quantity) === 250 ? 'bg-primary-600 text-white border-primary-600' : 'bg-white text-gray-700 border-gray-200 hover:bg-gray-50'">250g</button>
                                        <button type="button" @click="item.quantity = 300" class="px-3 py-1.5 rounded-full border text-xs font-semibold transition-colors" :class="Number(item.quantity) === 300 ? 'bg-primary-600 text-white border-primary-600' : 'bg-white text-gray-700 border-gray-200 hover:bg-gray-50'">300g</button>
                                        <button type="button" @click="item.quantity = 500" class="px-3 py-1.5 rounded-full border text-xs font-semibold transition-colors" :class="Number(item.quantity) === 500 ? 'bg-primary-600 text-white border-primary-600' : 'bg-white text-gray-700 border-gray-200 hover:bg-gray-50'">500g</button>
                                        <button type="button" @click="item.quantity = 1000" class="px-3 py-1.5 rounded-full border text-xs font-semibold transition-colors" :class="Number(item.quantity) === 1000 ? 'bg-primary-600 text-white border-primary-600' : 'bg-white text-gray-700 border-gray-200 hover:bg-gray-50'">1kg</button>
                                    </div>
                                    <div class="flex items-center gap-2">
                                        <button type="button" @click="item.quantity = Math.max(1, Number(item.quantity || 0) - 50)" class="w-10 h-11 rounded-xl border border-gray-300 text-gray-700 hover:bg-gray-50 font-bold">-</button>
                                        <input type="number" min="1" step="1" class="w-full px-4 py-3 border border-gray-300 rounded-xl focus:ring-2 focus:ring-primary-500 bg-white" :name="`items[${idx}][quantity]`" x-model="item.quantity" required>
                                        <button type="button" @click="item.quantity = Number(item.quantity || 0) + 50" class="w-10 h-11 rounded-xl border border-gray-300 text-gray-700 hover:bg-gray-50 font-bold">+</button>
                                    </div>
                                    <div class="text-xs text-gray-500 mt-1">Gunakan pilihan cepat atau ubah manual (tombol +/- menambah 50g)</div>
                                </div>
                            </div>
                        </div>
                    </template>

                    <button type="button" @click="addItem()" class="w-full border border-gray-300 text-gray-700 font-semibold py-3 px-6 rounded-xl hover:bg-gray-50 transition-colors">Tambah Produk</button>
                </div>
            </div>
        </div>

        <div class="space-y-6">
            <div class="bg-white rounded-2xl shadow-sm p-6">
                <h2 class="font-semibold text-gray-900 mb-4">Pelanggan & Pembayaran</h2>

                <div class="space-y-4">
                    <div class="flex items-center gap-6">
                        <label class="inline-flex items-center gap-2 text-sm text-gray-700">
                            <input type="radio" class="text-primary-600 focus:ring-primary-500" value="guest" x-model="customerMode">
                            Tanpa akun (offline)
                        </label>
                        <label class="inline-flex items-center gap-2 text-sm text-gray-700">
                            <input type="radio" class="text-primary-600 focus:ring-primary-500" value="account" x-model="customerMode">
                            Pilih akun customer
                        </label>
                    </div>

                    <div x-show="customerMode === 'guest'" x-cloak class="grid md:grid-cols-2 gap-3">
                        <div class="md:col-span-2">
                            <label class="block text-sm font-medium text-gray-700 mb-1">Nama Pelanggan</label>
                            <input type="text" name="customer_name" value="{{ old('customer_name') }}" class="w-full px-4 py-3 border border-gray-300 rounded-xl focus:ring-2 focus:ring-primary-500 bg-white" placeholder="Nama pelanggan">
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1">No. HP</label>
                            <input type="text" name="customer_phone" value="{{ old('customer_phone') }}" class="w-full px-4 py-3 border border-gray-300 rounded-xl focus:ring-2 focus:ring-primary-500 bg-white" placeholder="08xxxxxxxxxx">
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1">Email (opsional)</label>
                            <input type="email" name="customer_email" value="{{ old('customer_email') }}" class="w-full px-4 py-3 border border-gray-300 rounded-xl focus:ring-2 focus:ring-primary-500 bg-white" placeholder="email@contoh.com">
                        </div>
                    </div>

                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Pelanggan</label>
                        <select name="user_id" class="w-full px-4 py-3 border border-gray-300 rounded-xl focus:ring-2 focus:ring-primary-500 bg-white" :disabled="customerMode !== 'account'" :required="customerMode === 'account'">
                            <option value="">Pilih pelanggan</option>
                            @foreach($customers as $c)
                                <option value="{{ $c->id }}" {{ (string) old('user_id') === (string) $c->id ? 'selected' : '' }}>{{ $c->name }} — {{ $c->email }}</option>
                            @endforeach
                        </select>
                        @error('user_id')<p class="text-red-500 text-sm mt-1">{{ $message }}</p>@enderror
                    </div>

                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Metode Pembayaran</label>
                        <select name="payment_method" class="w-full px-4 py-3 border border-gray-300 rounded-xl focus:ring-2 focus:ring-primary-500 bg-white" required>
                            <option value="cash" {{ old('payment_method') === 'cash' ? 'selected' : '' }}>Cash</option>
                            <option value="transfer" {{ old('payment_method', 'transfer') === 'transfer' ? 'selected' : '' }}>Transfer</option>
                        </select>
                        @error('payment_method')<p class="text-red-500 text-sm mt-1">{{ $message }}</p>@enderror
                    </div>

                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Bukti Transfer (opsional)</label>
                        <input type="file" name="payment_proof" accept="image/*" class="w-full px-4 py-3 border border-gray-300 rounded-xl bg-white">
                        @error('payment_proof')<p class="text-red-500 text-sm mt-1">{{ $message }}</p>@enderror
                    </div>

                    <label class="inline-flex items-center gap-2 text-sm text-gray-700">
                        <input type="checkbox" name="mark_paid" value="1" class="rounded border-gray-300 text-primary-600 focus:ring-primary-500" {{ old('mark_paid') ? 'checked' : '' }}>
                        Tandai sebagai sudah dibayar
                    </label>

                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Catatan (opsional)</label>
                        <textarea name="notes" rows="3" class="w-full px-4 py-3 border border-gray-300 rounded-xl focus:ring-2 focus:ring-primary-500 bg-white" placeholder="Catatan admin">{{ old('notes') }}</textarea>
                        @error('notes')<p class="text-red-500 text-sm mt-1">{{ $message }}</p>@enderror
                    </div>
                </div>
            </div>

            <button type="submit" class="w-full bg-primary-600 hover:bg-primary-700 text-white font-semibold py-4 px-6 rounded-xl transition-colors">Simpan Pesanan Offline</button>
        </div>
    </form>
</div>
@endsection
