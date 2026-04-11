@extends('layouts.app')

@section('title', 'Checkout - Kelompok Usaha Bersama Bahari')

@section('content')
<section class="py-12 bg-gray-50">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <h1 class="text-3xl font-bold text-gray-900 mb-8">Checkout</h1>

        <form action="{{ route('checkout.process') }}" method="POST" enctype="multipart/form-data">
            @csrf
            @foreach($cartItems as $item)
                <input type="hidden" name="items[]" value="{{ $item->id }}">
            @endforeach
            <div class="lg:flex lg:space-x-8">
                <!-- Shipping Form -->
                <div class="flex-1">
                    <div class="bg-white rounded-2xl shadow-sm p-6 mb-6">
                        <h2 class="text-lg font-semibold text-gray-900 mb-4">Alamat Pengiriman</h2>
                        <div x-data="{
                            mode: '{{ old('address_mode', !empty($savedAddresses) ? 'saved' : 'new') }}',
                            addressKey: '{{ old('address_key', collect($savedAddresses)->search(fn($a) => !empty($a['is_default'])) !== false ? collect($savedAddresses)->search(fn($a) => !empty($a['is_default'])) : 0) }}'
                        }" class="space-y-4">
                            @if(!empty($savedAddresses))
                            <div class="flex items-center gap-6">
                                <label class="inline-flex items-center gap-2 text-sm text-gray-700">
                                    <input type="radio" name="address_mode" class="text-primary-600 focus:ring-primary-500" value="saved" x-model="mode">
                                    Pakai alamat tersimpan
                                </label>
                                <label class="inline-flex items-center gap-2 text-sm text-gray-700">
                                    <input type="radio" name="address_mode" class="text-primary-600 focus:ring-primary-500" value="new" x-model="mode">
                                    Tulis alamat baru
                                </label>
                            </div>

                            <div x-show="mode === 'saved'" x-cloak>
                                <label class="block text-sm font-medium text-gray-700 mb-1">Pilih Alamat</label>
                                <select name="address_key" x-model="addressKey" class="w-full px-4 py-3 border border-gray-300 rounded-xl focus:ring-2 focus:ring-primary-500 focus:border-primary-500">
                                    @foreach($savedAddresses as $index => $addr)
                                        <option value="{{ $index }}">
                                            {{ $addr['label'] ?? 'Alamat ' . ($index + 1) }} — {{ $addr['recipient_name'] ?? '' }} ({{ $addr['phone'] ?? '' }}) — {{ $addr['address'] ?? '' }}, {{ $addr['city'] ?? '' }}, {{ $addr['province'] ?? '' }} {{ $addr['postal_code'] ?? '' }}
                                        </option>
                                    @endforeach
                                </select>
                            </div>
                            @endif
                            @if(empty($savedAddresses))
                                <input type="hidden" name="address_mode" value="new">
                            @endif

                            <div x-show="mode === 'new'" x-cloak class="grid md:grid-cols-2 gap-4">
                                <div class="md:col-span-2">
                                    <label class="block text-sm font-medium text-gray-700 mb-1">Nama Penerima</label>
                                    <input type="text" name="recipient_name" value="{{ old('recipient_name', $user->name) }}" class="w-full px-4 py-3 border border-gray-300 rounded-xl focus:ring-2 focus:ring-primary-500 focus:border-primary-500 @error('recipient_name') border-red-500 @enderror">
                                    @error('recipient_name')<p class="text-red-500 text-sm mt-1">{{ $message }}</p>@enderror
                                </div>
                                <div class="md:col-span-2">
                                    <label class="block text-sm font-medium text-gray-700 mb-1">Nomor Telepon</label>
                                    <input type="text" name="phone" value="{{ old('phone', $user->phone) }}" class="w-full px-4 py-3 border border-gray-300 rounded-xl focus:ring-2 focus:ring-primary-500 focus:border-primary-500 @error('phone') border-red-500 @enderror" placeholder="08xxxxxxxxxx">
                                    @error('phone')<p class="text-red-500 text-sm mt-1">{{ $message }}</p>@enderror
                                </div>
                                <div class="md:col-span-2">
                                    <label class="block text-sm font-medium text-gray-700 mb-1">Alamat Lengkap</label>
                                    <textarea name="address" rows="3" class="w-full px-4 py-3 border border-gray-300 rounded-xl focus:ring-2 focus:ring-primary-500 focus:border-primary-500 @error('address') border-red-500 @enderror" placeholder="Nama jalan, nomor rumah, RT/RW, kelurahan, kecamatan">{{ old('address') }}</textarea>
                                    @error('address')<p class="text-red-500 text-sm mt-1">{{ $message }}</p>@enderror
                                </div>
                                <div>
                                    <label class="block text-sm font-medium text-gray-700 mb-1">Kota</label>
                                    <input type="text" name="city" value="{{ old('city') }}" class="w-full px-4 py-3 border border-gray-300 rounded-xl focus:ring-2 focus:ring-primary-500 focus:border-primary-500 @error('city') border-red-500 @enderror">
                                    @error('city')<p class="text-red-500 text-sm mt-1">{{ $message }}</p>@enderror
                                </div>
                                <div>
                                    <label class="block text-sm font-medium text-gray-700 mb-1">Provinsi</label>
                                    <input type="text" name="province" value="{{ old('province') }}" class="w-full px-4 py-3 border border-gray-300 rounded-xl focus:ring-2 focus:ring-primary-500 focus:border-primary-500 @error('province') border-red-500 @enderror">
                                    @error('province')<p class="text-red-500 text-sm mt-1">{{ $message }}</p>@enderror
                                </div>
                                <div>
                                    <label class="block text-sm font-medium text-gray-700 mb-1">Kode Pos</label>
                                    <input type="text" name="postal_code" value="{{ old('postal_code') }}" class="w-full px-4 py-3 border border-gray-300 rounded-xl focus:ring-2 focus:ring-primary-500 focus:border-primary-500 @error('postal_code') border-red-500 @enderror">
                                    @error('postal_code')<p class="text-red-500 text-sm mt-1">{{ $message }}</p>@enderror
                                </div>
                                <div>
                                    <label class="block text-sm font-medium text-gray-700 mb-1">Catatan (Opsional)</label>
                                    <input type="text" name="notes" value="{{ old('notes') }}" class="w-full px-4 py-3 border border-gray-300 rounded-xl focus:ring-2 focus:ring-primary-500 focus:border-primary-500" placeholder="Catatan untuk kurir">
                                </div>
                            </div>

                        </div>
                    </div>

                    <!-- Order Items -->
                    <div class="bg-white rounded-2xl shadow-sm p-6">
                        <h2 class="text-lg font-semibold text-gray-900 mb-4">Produk yang Dipesan</h2>
                        <div class="divide-y divide-gray-100">
                            @foreach($cartItems as $item)
                            <div class="py-4 flex items-center space-x-4">
                                <div class="w-16 h-16 bg-gradient-to-br from-primary-100 to-primary-50 rounded-lg overflow-hidden flex-shrink-0">
                                    @if($item->product->image)<img src="{{ $item->product->image_url }}" alt="{{ $item->product->name }}" class="w-full h-full object-cover">@else<div class="w-full h-full flex items-center justify-center"><span class="text-2xl">🐟</span></div>@endif
                                </div>
                                <div class="flex-1 min-w-0">
                                    <h3 class="font-medium text-gray-900">{{ $item->product->name }}</h3>
                                    @php
                                        $qtyLabel = $item->quantity >= 1000 ? (rtrim(rtrim(number_format($item->quantity / 1000, 2, ',', '.'), '0'), ',') . ' kg') : (number_format($item->quantity, 0, ',', '.') . ' gram');
                                    @endphp
                                    <p class="text-sm text-gray-500">{{ $qtyLabel }} x {{ $item->product->formatted_price_per_kg }}</p>
                                </div>
                                <div class="text-right"><span class="font-semibold text-gray-900">Rp {{ number_format($item->product->discounted_price_per_gram * $item->quantity, 0, ',', '.') }}</span></div>
                            </div>
                            @endforeach
                        </div>
                    </div>
                </div>

                <!-- Order Summary -->
                <div class="lg:w-96 mt-8 lg:mt-0">
                    <div class="bg-white rounded-2xl shadow-sm p-6 sticky top-24">
                        <h2 class="text-lg font-semibold text-gray-900 mb-4">Ringkasan Pesanan</h2>
                        <div class="space-y-3 text-sm">
                            <div class="flex justify-between"><span class="text-gray-600">Subtotal</span><span>Rp {{ number_format($subtotal, 0, ',', '.') }}</span></div>
                            <div class="flex justify-between"><span class="text-gray-600">Diskon</span><span class="text-green-700">- Rp {{ number_format($discount, 0, ',', '.') }}</span></div>
                            <div class="flex justify-between"><span class="text-gray-600">Ongkos Kirim ({{ number_format($totalWeight) }}gr)</span><span>Rp {{ number_format($shippingCost, 0, ',', '.') }}</span></div>
                        </div>
                        <hr class="my-4">
                        <div class="flex justify-between text-lg font-bold"><span>Total</span><span class="text-primary-700">Rp {{ number_format(($subtotal - $discount) + $shippingCost, 0, ',', '.') }}</span></div>
                        
                        <div class="mt-6 p-4 bg-blue-50 rounded-xl">
                            <div class="flex items-start space-x-3">
                                <svg class="w-5 h-5 text-blue-600 mt-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                                <div>
                                    <p class="text-sm text-blue-800 font-medium">Pembayaran Transfer</p>
                                    <p class="text-xs text-blue-600 mt-1">Transfer ke rekening di bawah lalu upload bukti transfer saat checkout.</p>
                                </div>
                            </div>
                        </div>

                        <div class="mt-4 p-4 bg-white border border-gray-200 rounded-xl">
                            <div class="text-sm font-semibold text-gray-900 mb-3">Informasi Rekening</div>
                            <div class="space-y-2 text-sm text-gray-700">
                                <div class="flex items-center justify-between gap-3"><span class="text-gray-600">Nama Penjual</span><span class="font-semibold text-right">{{ config('app.transfer_seller_name') }}</span></div>
                                <div class="flex items-center justify-between gap-3"><span class="text-gray-600">Bank</span><span class="font-semibold text-right">{{ config('app.transfer_bank_name') }}</span></div>
                                <div class="flex items-center justify-between gap-3"><span class="text-gray-600">No. Rekening</span><span class="font-mono font-semibold text-right">{{ config('app.transfer_account_number') }}</span></div>
                                <div class="flex items-center justify-between gap-3"><span class="text-gray-600">Atas Nama</span><span class="font-semibold text-right">{{ config('app.transfer_account_name') }}</span></div>
                            </div>
                        </div>

                        <div class="mt-4">
                            <label class="block text-sm font-medium text-gray-700 mb-1">Upload Bukti Transfer (wajib)</label>
                            <input type="file" name="payment_proof" accept="image/*" required class="w-full px-4 py-3 border border-gray-300 rounded-xl bg-white">
                            @error('payment_proof')<p class="text-red-500 text-sm mt-1">{{ $message }}</p>@enderror
                            <p class="text-xs text-gray-500 mt-1">Format: JPG/PNG/WebP, max 2MB</p>
                        </div>

                        <button type="submit" class="mt-6 w-full bg-primary-600 hover:bg-primary-700 text-white font-semibold py-4 px-6 rounded-xl transition-colors flex items-center justify-center">
                            Buat Pesanan
                            <svg class="w-5 h-5 ml-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 8l4 4m0 0l-4 4m4-4H3"></path></svg>
                        </button>
                        <a href="{{ route('cart.index') }}" class="mt-3 w-full border border-gray-300 text-gray-700 font-medium py-3 px-6 rounded-xl hover:bg-gray-50 transition-colors flex items-center justify-center">Kembali ke Keranjang</a>
                    </div>
                </div>
            </div>
        </form>
    </div>
</section>
@endsection
