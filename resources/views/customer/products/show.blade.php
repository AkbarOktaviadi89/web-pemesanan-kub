@extends('layouts.app')

@section('title', $product->name . ' - Kelompok Usaha Bersama Bahari')

@section('content')
<section class="py-12">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <!-- Breadcrumb -->
        <nav class="flex mb-8" aria-label="Breadcrumb">
            <ol class="inline-flex items-center space-x-2 text-sm">
                <li><a href="{{ route('home') }}" class="text-gray-500 hover:text-primary-600">Beranda</a></li>
                <li><svg class="w-4 h-4 text-gray-400" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M7.293 14.707a1 1 0 010-1.414L10.586 10 7.293 6.707a1 1 0 011.414-1.414l4 4a1 1 0 010 1.414l-4 4a1 1 0 01-1.414 0z" clip-rule="evenodd"></path></svg></li>
                <li><a href="{{ route('products.index') }}" class="text-gray-500 hover:text-primary-600">Produk</a></li>
                <li><svg class="w-4 h-4 text-gray-400" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M7.293 14.707a1 1 0 010-1.414L10.586 10 7.293 6.707a1 1 0 011.414-1.414l4 4a1 1 0 010 1.414l-4 4a1 1 0 01-1.414 0z" clip-rule="evenodd"></path></svg></li>
                <li><span class="text-gray-900 font-medium">{{ $product->name }}</span></li>
            </ol>
        </nav>

        <div class="grid lg:grid-cols-2 gap-12">
            <!-- Product Image -->
            <div class="bg-white rounded-2xl shadow-sm p-6">
                <div class="aspect-square rounded-xl overflow-hidden bg-gradient-to-br from-primary-100 to-primary-50">
                    @if($product->image)
                    <img src="{{ $product->image_url }}" alt="{{ $product->name }}" class="w-full h-full object-cover">
                    @else
                    <div class="w-full h-full flex items-center justify-center"><span class="text-9xl">🐟</span></div>
                    @endif
                </div>
            </div>

            <!-- Product Info -->
            <div>
                <div class="flex items-center space-x-2 mb-4">
                    @if($product->category)<a href="{{ route('products.category', $product->category->slug) }}" class="text-primary-600 text-sm font-medium hover:underline">{{ $product->category->name }}</a>@endif
                    @if($product->is_featured)<span class="bg-accent-500 text-white text-xs font-semibold px-3 py-1 rounded-full">Best Seller</span>@endif
                    @if($product->has_discount)<span class="bg-red-500 text-white text-xs font-semibold px-3 py-1 rounded-full">Diskon {{ number_format($product->discount_percent, 0, ',', '.') }}%</span>@endif
                </div>

                <h1 class="text-3xl font-bold text-gray-900">{{ $product->name }}</h1>

                <div class="mt-3 flex items-center gap-2 text-sm text-gray-600">
                    @php $avg = (float) ($product->reviews_avg_rating ?? 0); @endphp
                    <div class="flex items-center">
                        @for($i = 1; $i <= 5; $i++)
                            <svg class="w-4 h-4 {{ $i <= round($avg) ? 'text-yellow-400' : 'text-gray-300' }}" fill="currentColor" viewBox="0 0 20 20"><path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"></path></svg>
                        @endfor
                    </div>
                    <span>{{ number_format($avg, 1, ',', '.') }}/5</span>
                    <span>•</span>
                    <span>{{ $product->reviews_count ?? 0 }} penilaian</span>
                </div>
                
                <div class="mt-4">
                    <div class="flex items-end gap-3 flex-wrap">
                        <span class="text-4xl font-bold text-primary-700">{{ $product->formatted_price_per_kg }}</span>
                        <span class="text-gray-500 text-sm">{{ $product->formatted_price_per_gram }}</span>
                        @if($product->has_discount)
                            <span class="text-gray-400 text-sm line-through">Rp {{ number_format($product->price_per_kg, 0, ',', '.') }}/kg</span>
                        @endif
                    </div>
                </div>

                <div class="mt-6 prose prose-sm text-gray-600">
                    <p>{{ $product->description ?? $product->short_description }}</p>
                </div>

                <div class="mt-6 p-4 bg-gray-50 rounded-xl">
                    <div class="flex items-center justify-between text-sm">
                        <span class="text-gray-600">Stok Tersedia</span>
                        <span class="font-semibold {{ $product->stock > 10 ? 'text-green-600' : 'text-red-600' }}">{{ $product->stock }} unit</span>
                    </div>
                    <div class="flex items-center justify-between text-sm mt-2">
                        <span class="text-gray-600">Berat</span>
                        <span class="font-semibold text-gray-900">{{ $product->weight }} gram</span>
                    </div>
                </div>

                @if($product->stock > 0)
                @auth
                <form action="{{ route('cart.add', $product) }}" method="POST" class="mt-6">
                    @csrf
                    @php
                        $presetGrams = array_values(array_unique(array_filter([
                            100,
                            250,
                            300,
                            500,
                            (int) $product->weight,
                        ], fn ($v) => is_int($v) && $v > 0)));
                        sort($presetGrams);
                    @endphp
                    <div x-data="{ unit: 'gram', amount: {{ (int) $product->weight }}, setGram(g){ this.unit = 'gram'; this.amount = g; }, setKg(k){ this.unit = 'kg'; this.amount = k; } }" class="space-y-3 mb-4">
                        <div class="flex flex-wrap items-center gap-2">
                            <span class="text-sm font-medium text-gray-700 mr-1">Pilih cepat:</span>
                            @foreach($presetGrams as $g)
                                <button type="button" @click="setGram({{ $g }})" class="px-3 py-1.5 rounded-full border text-sm font-semibold transition-colors"
                                        :class="unit === 'gram' && Number(amount) === {{ $g }} ? 'bg-primary-600 text-white border-primary-600' : 'bg-white text-gray-700 border-gray-200 hover:bg-gray-50'">
                                    {{ number_format($g, 0, ',', '.') }}g
                                </button>
                            @endforeach
                            <button type="button" @click="setKg(1)" class="px-3 py-1.5 rounded-full border text-sm font-semibold transition-colors"
                                    :class="unit === 'kg' && Number(amount) === 1 ? 'bg-primary-600 text-white border-primary-600' : 'bg-white text-gray-700 border-gray-200 hover:bg-gray-50'">
                                1kg
                            </button>
                        </div>

                        <div class="grid sm:grid-cols-3 gap-3">
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1">Satuan</label>
                            <select name="unit" x-model="unit" class="w-full px-4 py-3 border border-gray-300 rounded-xl focus:ring-2 focus:ring-primary-500 focus:border-primary-500">
                                <option value="gram">gram</option>
                                <option value="kg">kg</option>
                            </select>
                        </div>
                        <div class="sm:col-span-2">
                            <label class="block text-sm font-medium text-gray-700 mb-1">Jumlah</label>
                            <input type="number" name="amount" x-model="amount" :step="unit === 'kg' ? 0.1 : 1" :min="unit === 'kg' ? 0.1 : 1" class="w-full px-4 py-3 border border-gray-300 rounded-xl focus:ring-2 focus:ring-primary-500 focus:border-primary-500" placeholder="Contoh: 250 (gram) atau 1 (kg)">
                            <p class="text-xs text-gray-500 mt-1">Beli per gram atau per kg</p>
                        </div>
                    </div>
                    </div>
                    <button type="submit" class="w-full bg-primary-600 hover:bg-primary-700 text-white font-semibold py-4 px-6 rounded-xl transition-colors flex items-center justify-center">
                        <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 3h2l.4 2M7 13h10l4-8H5.4M7 13L5.4 5M7 13l-2.293 2.293c-.63.63-.184 1.707.707 1.707H17m0 0a2 2 0 100 4 2 2 0 000-4zm-8 2a2 2 0 11-4 0 2 2 0 014 0z"></path></svg>
                        Tambah ke Keranjang
                    </button>
                </form>
                @else
                <div class="mt-6">
                    <a href="{{ route('login') }}" class="block w-full bg-primary-600 hover:bg-primary-700 text-white font-semibold py-4 px-6 rounded-xl transition-colors text-center">Login untuk Membeli</a>
                    <p class="text-center text-sm text-gray-500 mt-2">Belum punya akun? <a href="{{ route('register') }}" class="text-primary-600 hover:underline">Daftar</a></p>
                </div>
                @endauth
                @else
                <div class="mt-6 p-4 bg-red-50 rounded-xl text-center">
                    <span class="text-red-600 font-semibold">Stok Habis</span>
                    <p class="text-sm text-red-500 mt-1">Produk ini sedang tidak tersedia</p>
                </div>
                @endif
            </div>
        </div>

        <!-- Related Products -->
        @if($relatedProducts->isNotEmpty())
        <div class="mt-16">
            <h2 class="text-2xl font-bold text-gray-900 mb-6">Produk Terkait</h2>
            <div class="grid sm:grid-cols-2 lg:grid-cols-4 gap-6">
                @foreach($relatedProducts as $related)
                <div class="group bg-white rounded-2xl shadow-sm hover:shadow-xl transition-all duration-300 overflow-hidden">
                    <a href="{{ route('products.show', $related->slug) }}">
                        <div class="relative aspect-square overflow-hidden bg-gradient-to-br from-primary-100 to-primary-50">
                            @if($related->image)<img src="{{ $related->image_url }}" alt="{{ $related->name }}" class="w-full h-full object-cover group-hover:scale-110 transition-transform duration-500">@else<div class="absolute inset-0 flex items-center justify-center"><span class="text-6xl">🐟</span></div>@endif
                        </div>
                    </a>
                    <div class="p-5">
                        <h3 class="font-semibold text-gray-900 group-hover:text-primary-600"><a href="{{ route('products.show', $related->slug) }}">{{ $related->name }}</a></h3>
                        <span class="text-lg font-bold text-primary-700">{{ $related->formatted_price_per_kg }}</span>
                    </div>
                </div>
                @endforeach
            </div>
        </div>
        @endif

        <div class="mt-16">
            <h2 class="text-2xl font-bold text-gray-900 mb-6">Penilaian Produk</h2>
            @if(($product->reviews_count ?? 0) > 0)
                <div class="space-y-4">
                    @foreach($product->reviews->take(10) as $review)
                        <div class="bg-white rounded-2xl shadow-sm p-6">
                            <div class="flex items-center justify-between gap-4">
                                <div class="flex items-center gap-3">
                                    <div class="w-10 h-10 bg-primary-100 rounded-full flex items-center justify-center"><span class="text-primary-700 font-semibold">{{ substr($review->user->name ?? 'U', 0, 1) }}</span></div>
                                    <div>
                                        <div class="font-semibold text-gray-900">{{ $review->user->name ?? 'Pengguna' }}</div>
                                        <div class="text-xs text-gray-500">{{ $review->created_at->format('d M Y') }}</div>
                                    </div>
                                </div>
                                <div class="flex items-center">
                                    @for($i = 1; $i <= 5; $i++)
                                        <svg class="w-4 h-4 {{ $i <= (int) $review->rating ? 'text-yellow-400' : 'text-gray-300' }}" fill="currentColor" viewBox="0 0 20 20"><path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"></path></svg>
                                    @endfor
                                </div>
                            </div>
                            @if($review->comment)
                                <p class="text-gray-700 mt-4">{{ $review->comment }}</p>
                            @endif
                        </div>
                    @endforeach
                </div>
            @else
                <div class="bg-white rounded-2xl shadow-sm p-6 text-gray-600">Belum ada penilaian untuk produk ini.</div>
            @endif
        </div>
    </div>
</section>
@endsection
