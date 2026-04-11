@extends('layouts.app')

@section('title', 'Katalog Produk - Kelompok Usaha Bersama Bahari')

@section('content')
<section class="bg-gradient-to-r from-primary-700 to-primary-600 py-12">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 text-center">
        <h1 class="text-3xl md:text-4xl font-bold text-white">{{ isset($category) ? $category->name : 'Katalog Produk' }}</h1>
        <p class="mt-3 text-primary-100">{{ isset($category) ? $category->description : 'Temukan berbagai pilihan ikan teri berkualitas premium' }}</p>
    </div>
</section>

<section class="py-12">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="lg:flex lg:space-x-8">
            <!-- Sidebar -->
            <aside class="lg:w-64 flex-shrink-0 mb-8 lg:mb-0">
                <div class="bg-white rounded-2xl shadow-sm p-6 sticky top-24">
                    <h3 class="font-semibold text-gray-900 mb-4">Filter</h3>
                    <form action="{{ route('products.index') }}" method="GET">
                        <div class="mb-6">
                            <label class="block text-sm font-medium text-gray-700 mb-2">Cari Produk</label>
                            <input type="text" name="search" value="{{ request('search') }}" placeholder="Nama produk..." class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-primary-500 focus:border-primary-500">
                        </div>
                        <div class="mb-6">
                            <label class="block text-sm font-medium text-gray-700 mb-2">Kategori</label>
                            <div class="space-y-2">
                                <label class="flex items-center"><input type="radio" name="category" value="" {{ !request('category') ? 'checked' : '' }} class="h-4 w-4 text-primary-600"><span class="ml-2 text-sm text-gray-700">Semua Kategori</span></label>
                                @foreach($categories as $cat)
                                <label class="flex items-center"><input type="radio" name="category" value="{{ $cat->slug }}" {{ request('category') == $cat->slug ? 'checked' : '' }} class="h-4 w-4 text-primary-600"><span class="ml-2 text-sm text-gray-700">{{ $cat->name }}</span></label>
                                @endforeach
                            </div>
                        </div>
                        <div class="mb-6">
                            <label class="block text-sm font-medium text-gray-700 mb-2">Urutkan</label>
                            <select name="sort" class="w-full px-3 py-2 border border-gray-300 rounded-lg text-sm focus:ring-2 focus:ring-primary-500">
                                <option value="newest" {{ request('sort') == 'newest' ? 'selected' : '' }}>Terbaru</option>
                                <option value="best_seller" {{ request('sort') == 'best_seller' ? 'selected' : '' }}>Best Seller</option>
                                <option value="price_low" {{ request('sort') == 'price_low' ? 'selected' : '' }}>Harga: Rendah ke Tinggi</option>
                                <option value="price_high" {{ request('sort') == 'price_high' ? 'selected' : '' }}>Harga: Tinggi ke Rendah</option>
                            </select>
                        </div>
                        <button type="submit" class="w-full bg-primary-600 hover:bg-primary-700 text-white font-medium py-2 px-4 rounded-lg transition-colors">Terapkan Filter</button>
                    </form>
                    @if(request()->hasAny(['search', 'category', 'sort']))
                    <a href="{{ route('products.index') }}" class="block mt-3 text-center text-sm text-gray-600 hover:text-primary-600">Reset Filter</a>
                    @endif
                </div>
            </aside>

            <!-- Products -->
            <div class="flex-1">
                <div class="flex items-center justify-between mb-6">
                    <p class="text-gray-600">Menampilkan <span class="font-semibold">{{ $products->total() }}</span> produk</p>
                </div>
                <div class="grid sm:grid-cols-2 lg:grid-cols-3 gap-6">
                    @forelse($products as $product)
                    <div class="group bg-white rounded-2xl shadow-sm hover:shadow-xl transition-all duration-300 overflow-hidden border border-gray-100">
                        <a href="{{ route('products.show', $product->slug) }}" class="block">
                            <div class="relative aspect-square overflow-hidden bg-gradient-to-br from-primary-100 to-primary-50">
                                @if($product->image)
                                <img src="{{ $product->image_url }}" alt="{{ $product->name }}" class="w-full h-full object-cover group-hover:scale-110 transition-transform duration-500">
                                @else
                                <div class="absolute inset-0 flex items-center justify-center"><span class="text-6xl">🐟</span></div>
                                @endif
                                @if($product->is_featured)<span class="absolute top-3 left-3 bg-accent-500 text-white text-xs font-semibold px-3 py-1 rounded-full">Best Seller</span>@endif
                                @if($product->has_discount)<span class="absolute bottom-3 left-3 bg-red-500 text-white text-xs font-semibold px-3 py-1 rounded-full">Diskon {{ number_format($product->discount_percent, 0, ',', '.') }}%</span>@endif
                                @if($product->stock <= 0)<div class="absolute inset-0 bg-black/50 flex items-center justify-center"><span class="bg-red-500 text-white px-4 py-2 rounded-full font-semibold">Stok Habis</span></div>@elseif($product->stock < 10)<span class="absolute top-3 right-3 bg-red-500 text-white text-xs font-semibold px-3 py-1 rounded-full">Sisa {{ $product->stock }}</span>@endif
                            </div>
                        </a>
                        <div class="p-5">
                            <span class="text-primary-600 text-xs font-medium">{{ $product->category->name ?? 'Kategori' }}</span>
                            <h3 class="font-semibold text-gray-900 mt-1 group-hover:text-primary-600 transition-colors"><a href="{{ route('products.show', $product->slug) }}">{{ $product->name }}</a></h3>
                            <div class="mt-2 flex items-center gap-2 text-xs text-gray-500">
                                @php $avg = (float) ($product->reviews_avg_rating ?? 0); @endphp
                                <div class="flex items-center">
                                    @for($i = 1; $i <= 5; $i++)
                                        <svg class="w-4 h-4 {{ $i <= round($avg) ? 'text-yellow-400' : 'text-gray-300' }}" fill="currentColor" viewBox="0 0 20 20"><path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"></path></svg>
                                    @endfor
                                </div>
                                <span>{{ number_format($avg, 1, ',', '.') }}</span>
                                <span>({{ $product->reviews_count ?? 0 }})</span>
                            </div>
                            <p class="text-gray-500 text-sm mt-1 line-clamp-2">{{ $product->short_description }}</p>
                            <div class="flex items-center justify-between mt-4">
                                <div>
                                    <div class="text-lg font-bold text-primary-700">{{ $product->formatted_price_per_kg }}</div>
                                    <div class="text-xs text-gray-500">{{ $product->formatted_price_per_gram }}</div>
                                </div>
                                @if($product->stock > 0)
                                @auth
                                <button type="button" onclick='window.dispatchEvent(new CustomEvent("quick-add-open", { detail: { action: @json(route('cart.add', $product)), name: @json($product->name), defaultWeight: {{ (int) $product->weight }} } }))' class="w-10 h-10 bg-primary-100 hover:bg-primary-600 text-primary-600 hover:text-white rounded-full flex items-center justify-center transition-colors" title="Tambah ke Keranjang">
                                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6v6m0 0v6m0-6h6m-6 0H6"></path></svg>
                                </button>
                                @else
                                <a href="{{ route('login') }}" class="w-10 h-10 bg-primary-100 hover:bg-primary-600 text-primary-600 hover:text-white rounded-full flex items-center justify-center transition-colors"><svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6v6m0 0v6m0-6h6m-6 0H6"></path></svg></a>
                                @endauth
                                @endif
                            </div>
                        </div>
                    </div>
                    @empty
                    <div class="col-span-full text-center py-12">
                        <div class="text-6xl mb-4">🔍</div>
                        <h3 class="text-lg font-semibold text-gray-900 mb-2">Produk Tidak Ditemukan</h3>
                        <p class="text-gray-600 mb-4">Coba ubah filter pencarian Anda</p>
                        <a href="{{ route('products.index') }}" class="inline-flex items-center text-primary-600 hover:text-primary-700 font-medium">← Lihat Semua Produk</a>
                    </div>
                    @endforelse
                </div>
                @if($products->hasPages())
                <div class="mt-8">{{ $products->withQueryString()->links() }}</div>
                @endif
            </div>
        </div>
    </div>
</section>
@endsection
