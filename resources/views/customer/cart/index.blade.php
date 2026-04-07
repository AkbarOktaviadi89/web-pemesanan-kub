@extends('layouts.app')

@section('title', 'Keranjang Belanja - Kelompok Usaha Bersama Bahari')

@section('content')
<section class="py-12">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <h1 class="text-3xl font-bold text-gray-900 mb-8">Keranjang Belanja</h1>

        @if($cartItems->isEmpty())
        <div class="text-center py-16">
            <div class="text-6xl mb-4">🛒</div>
            <h2 class="text-xl font-semibold text-gray-900 mb-2">Keranjang Anda Kosong</h2>
            <p class="text-gray-600 mb-6">Belum ada produk di keranjang belanja Anda</p>
            <a href="{{ route('products.index') }}" class="inline-flex items-center px-6 py-3 bg-primary-600 text-white font-semibold rounded-xl hover:bg-primary-700 transition-colors">
                Mulai Belanja
                <svg class="w-5 h-5 ml-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 8l4 4m0 0l-4 4m4-4H3"></path></svg>
            </a>
        </div>
        @else   
        <div x-data="{ selected: @json($cartItems->pluck('id')), allIds: @json($cartItems->pluck('id')), toggleAll(e){ this.selected = e.target.checked ? this.allIds.slice() : []; } }" class="lg:flex lg:space-x-8">
            <!-- Cart Items -->
            <div class="flex-1">
                <div class="bg-white rounded-2xl shadow-sm overflow-hidden">
                    <div class="p-6 border-b border-gray-100">
                        <div class="flex items-center justify-between">
                            <div class="flex items-center gap-4">
                                <span class="font-semibold text-gray-900">{{ $cartItems->count() }} Produk</span>
                                <label class="inline-flex items-center gap-2 text-sm text-gray-600">
                                    <input type="checkbox" class="rounded border-gray-300 text-primary-600 focus:ring-primary-500" :checked="selected.length === allIds.length" @change="toggleAll($event)">
                                    Pilih semua
                                </label>
                            </div>
                            <form action="{{ route('cart.clear') }}" method="POST" onsubmit="return confirm('Kosongkan keranjang?')">@csrf @method('DELETE')<button type="submit" class="text-red-600 hover:text-red-700 text-sm font-medium">Kosongkan Keranjang</button></form>
                        </div>
                    </div>
                    <div class="divide-y divide-gray-100">
                        @foreach($cartItems as $item)
                        <!-- MOBILE CARD -->
<div class="sm:hidden bg-white rounded-xl shadow-sm p-4 space-y-4">
    <!-- Produk -->
    <div class="flex gap-3">
        <div class="pt-1">
            <input type="checkbox" value="{{ $item->id }}" x-model="selected" class="rounded border-gray-300 text-primary-600 focus:ring-primary-500">
        </div>
        <div class="w-16 h-16 bg-gradient-to-br from-primary-100 to-primary-50 rounded-lg overflow-hidden flex-shrink-0">
            @if($item->product->image)
                <img src="{{ $item->product->image_url }}" alt="{{ $item->product->name }}" class="w-full h-full object-cover">
            @else
                <div class="w-full h-full flex items-center justify-center text-2xl">🐟</div>
            @endif
        </div>

        <div class="flex-1">
            <h3 class="font-semibold text-gray-900 text-sm leading-tight">
                {{ $item->product->name }}
            </h3>
            <p class="text-xs text-gray-500">
                {{ $item->product->category->name ?? '' }} • {{ $item->product->weight }}gr
            </p>
            <p class="text-primary-700 font-semibold text-sm mt-1">
                {{ $item->product->formatted_price_per_kg }}
            </p>
        </div>
    </div>

    <!-- Quantity -->
    <div class="flex items-center justify-between">
        @php
            $defaultUnit = $item->quantity >= 1000 ? 'kg' : 'gram';
            $defaultAmount = $item->quantity >= 1000 ? $item->quantity / 1000 : $item->quantity;
        @endphp
        <form action="{{ route('cart.update', $item) }}" method="POST" x-data="{ unit: '{{ $defaultUnit }}' }" class="flex items-center gap-2">
            @csrf @method('PATCH')
            <select name="unit" x-model="unit" class="px-3 py-2 border border-gray-300 rounded-lg text-sm">
                <option value="gram">gram</option>
                <option value="kg">kg</option>
            </select>
            <input type="number" name="amount" value="{{ old('amount', $defaultAmount) }}" step="0.1" min="0.1" class="w-28 px-3 py-2 border border-gray-300 rounded-lg text-sm">
            <button type="submit" class="px-3 py-2 bg-gray-100 hover:bg-gray-200 rounded-lg text-sm font-semibold">Ubah</button>
        </form>

        <p class="font-bold text-gray-900 text-sm">
            Rp {{ number_format($item->product->discounted_price_per_gram * $item->quantity, 0, ',', '.') }}
        </p>
    </div>

    <!-- Aksi -->
    <div class="flex justify-between items-center border-t pt-3">
        <a href="{{ route('products.show', $item->product->slug) }}" class="text-sm text-primary-600 font-medium">
            Lihat Produk
        </a>

        <form action="{{ route('cart.remove', $item) }}" method="POST">
            @csrf @method('DELETE')
            <button type="submit" class="text-red-500 text-sm font-medium">
                Hapus
            </button>
        </form>
    </div>
</div>

                        <div class="p-6 flex items-center space-x-4">
                            <div class="hidden sm:block">
                                <input type="checkbox" value="{{ $item->id }}" x-model="selected" class="rounded border-gray-300 text-primary-600 focus:ring-primary-500">
                            </div>
                            <div class="w-20 h-20 bg-gradient-to-br from-primary-100 to-primary-50 rounded-xl overflow-hidden flex-shrink-0">
                                @if($item->product->image)<img src="{{ $item->product->image_url }}" alt="{{ $item->product->name }}" class="w-full h-full object-cover">@else<div class="w-full h-full flex items-center justify-center"><span class="text-3xl">🐟</span></div>@endif
                            </div>
                            <div class="flex-1 min-w-0">
                                <h3 class="font-semibold text-gray-900"><a href="{{ route('products.show', $item->product->slug) }}" class="hover:text-primary-600">{{ $item->product->name }}</a></h3>
                                <p class="text-sm text-gray-500">{{ $item->product->category->name ?? '' }} • {{ $item->product->weight }}gr</p>
                                <p class="text-primary-700 font-semibold mt-1">{{ $item->product->formatted_price_per_kg }}</p>
                            </div>
                            <div class="flex items-center space-x-4">
                                @php
                                    $defaultUnit = $item->quantity >= 1000 ? 'kg' : 'gram';
                                    $defaultAmount = $item->quantity >= 1000 ? $item->quantity / 1000 : $item->quantity;
                                @endphp
                                <form action="{{ route('cart.update', $item) }}" method="POST" x-data="{ unit: '{{ $defaultUnit }}' }" class="flex items-center gap-2">
                                    @csrf @method('PATCH')
                                    <select name="unit" x-model="unit" class="px-3 py-2 border border-gray-300 rounded-lg text-sm">
                                        <option value="gram">gram</option>
                                        <option value="kg">kg</option>
                                    </select>
                                    <input type="number" name="amount" value="{{ old('amount', $defaultAmount) }}" step="0.1" min="0.1" class="w-28 px-3 py-2 border border-gray-300 rounded-lg text-sm">
                                    <button type="submit" class="px-3 py-2 bg-gray-100 hover:bg-gray-200 rounded-lg text-sm font-semibold">Ubah</button>
                                </form>
                                <div class="text-right">
                                    <p class="font-bold text-gray-900">Rp {{ number_format($item->product->discounted_price_per_gram * $item->quantity, 0, ',', '.') }}</p>
                                </div>
                                <form action="{{ route('cart.remove', $item) }}" method="POST">@csrf @method('DELETE')<button type="submit" class="text-red-500 hover:text-red-700"><svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"></path></svg></button></form>
                            </div>
                        </div>
                        @endforeach
                    </div>
                </div>
            </div>

            <!-- Summary -->
            <div class="lg:w-96 mt-8 lg:mt-0">
                <div class="bg-white rounded-2xl shadow-sm p-6 sticky top-24">
                    <h2 class="text-lg font-semibold text-gray-900 mb-4">Ringkasan Belanja</h2>
                    <div class="space-y-3 text-sm">
                        <div class="flex justify-between"><span class="text-gray-600">Subtotal ({{ $cartItems->count() }} produk)</span><span class="font-semibold">Rp {{ number_format($subtotal, 0, ',', '.') }}</span></div>
                        <div class="flex justify-between"><span class="text-gray-600">Total Berat</span><span class="font-semibold">{{ number_format($totalWeight) }} gram</span></div>
                    </div>
                    <hr class="my-4">
                    <div class="flex justify-between text-lg font-bold">
                        <span>Total</span><span class="text-primary-700">Rp {{ number_format($subtotal, 0, ',', '.') }}</span>
                    </div>
                    <p class="text-xs text-gray-500 mt-2">*Ongkos kirim dihitung saat checkout</p>
                    <form action="{{ route('checkout.index') }}" method="GET" class="mt-6">
                        <template x-for="id in selected" :key="id">
                            <input type="hidden" name="items[]" :value="id">
                        </template>
                        <button type="submit" class="w-full bg-primary-600 hover:bg-primary-700 text-white font-semibold py-4 px-6 rounded-xl transition-colors flex items-center justify-center" :disabled="selected.length === 0" :class="selected.length === 0 ? 'opacity-50 cursor-not-allowed' : ''">
                            Checkout Terpilih
                            <svg class="w-5 h-5 ml-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 8l4 4m0 0l-4 4m4-4H3"></path></svg>
                        </button>
                    </form>
                    <a href="{{ route('products.index') }}" class="mt-3 w-full border border-gray-300 text-gray-700 font-medium py-3 px-6 rounded-xl hover:bg-gray-50 transition-colors flex items-center justify-center">Lanjut Belanja</a>
                </div>
            </div>
        </div>
        @endif
    </div>
</section>
@endsection
