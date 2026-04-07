@extends('layouts.app')

@section('title', 'Kelompok Usaha Bersama Bahari - E-Commerce Ikan Teri Premium')

@section('content')
@php
    $sliderImages = [
        asset('images/slider/slide-1.jpg'),
        asset('images/slider/slide-2.jpg'),
        asset('images/slider/slide-3.jpg'),
        asset('images/slider/slide-4.jpg'),
    ];

    $slides = [
        ['image' => $sliderImages[0], 'title' => 'Jelajahi Rasa Laut', 'subtitle' => 'Kelompok Usaha Bersama Bahari menyediakan ikan teri berkualitas premium dari nelayan tradisional.'],
        ['image' => $sliderImages[1], 'title' => 'Dari Pesisir ke Rumah Anda', 'subtitle' => 'Segar, higienis, dan dikirim ke seluruh Indonesia dengan kemasan rapi.'],
        ['image' => $sliderImages[2], 'title' => 'Pulau-Pulau Nusantara', 'subtitle' => 'Nikmati cita rasa terbaik dari hasil laut pilihan.'],
        ['image' => $sliderImages[3], 'title' => 'Kualitas yang Konsisten', 'subtitle' => 'Standar kualitas tinggi untuk setiap produk yang Anda pesan.'],
    ];
@endphp
<!-- Hero Slider -->
<section x-data='{
    active: 0,
    slides: @json($slides),
    init() {
        setInterval(() => { this.active = (this.active + 1) % this.slides.length; }, 5000);
    }
}' class="relative overflow-hidden">
    <div class="absolute inset-0 bg-black/40"></div>
    <template x-for="(slide, idx) in slides" :key="idx">
        <div x-show="active === idx" x-transition.opacity.duration.500ms class="absolute inset-0">
            <div class="absolute inset-0 bg-gradient-to-r from-primary-900/80 via-primary-800/50 to-primary-700/30"></div>
            <div class="absolute inset-0 bg-cover bg-center" :style="`background-image:url('${slide.image}')`"></div>
        </div>
    </template>

    <div class="relative max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 h-full min-h-[calc(100vh-4rem)] flex items-center">
        <div class="grid lg:grid-cols-2 gap-12 items-center w-full">
            <div>
                <span class="inline-flex items-center px-4 py-2 bg-white/10 backdrop-blur-sm rounded-full text-white text-sm font-medium mb-6">
                    🐟 Ikan Teri Segar Berkualitas Premium
                </span>
                <h1 class="text-4xl md:text-5xl lg:text-6xl font-bold text-white leading-tight" x-text="slides[active].title"></h1>
                <p class="mt-6 text-lg text-primary-100 max-w-lg" x-text="slides[active].subtitle"></p>
                <div class="mt-8 flex flex-wrap gap-4">
                    <a href="{{ route('products.index') }}" class="inline-flex items-center px-8 py-4 bg-white text-primary-700 font-semibold rounded-xl hover:bg-gray-100 transition-all shadow-lg">
                        Belanja Sekarang
                        <svg class="w-5 h-5 ml-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 8l4 4m0 0l-4 4m4-4H3"></path></svg>
                    </a>
                    <a href="{{ route('about') }}" class="inline-flex items-center px-8 py-4 border-2 border-white/30 text-white font-semibold rounded-xl hover:bg-white/10 transition-all">
                        Tentang Kami
                    </a>
                </div>
                <div class="mt-10 flex items-center space-x-8">
                    <div><span class="text-3xl font-bold text-white">500+</span><p class="text-primary-200 text-sm">Pelanggan Puas</p></div>
                    <div><span class="text-3xl font-bold text-white">10+</span><p class="text-primary-200 text-sm">Varian Produk</p></div>
                    <div><span class="text-3xl font-bold text-white">5★</span><p class="text-primary-200 text-sm">Rating Terbaik</p></div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Features Section -->
<section class="py-16 bg-white">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="grid sm:grid-cols-2 lg:grid-cols-4 gap-6">
            <div class="bg-gray-50 rounded-2xl p-6 hover:shadow-md transition-shadow">
                <div class="w-12 h-12 bg-primary-100 rounded-xl flex items-center justify-center mb-4">
                    <svg class="w-6 h-6 text-primary-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 8h14M5 8a2 2 0 110-4h14a2 2 0 110 4M5 8v10a2 2 0 002 2h10a2 2 0 002-2V8m-9 4h4"></path></svg>
                </div>
                <h3 class="font-semibold text-gray-900 mb-2">Gratis Ongkir</h3>
                <p class="text-gray-600 text-sm">Pengiriman gratis untuk pembelian minimal Rp 200.000</p>
            </div>
            <div class="bg-gray-50 rounded-2xl p-6 hover:shadow-md transition-shadow">
                <div class="w-12 h-12 bg-primary-100 rounded-xl flex items-center justify-center mb-4">
                    <svg class="w-6 h-6 text-primary-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"></path></svg>
                </div>
                <h3 class="font-semibold text-gray-900 mb-2">Kualitas Terjamin</h3>
                <p class="text-gray-600 text-sm">Produk segar langsung dari nelayan dengan standar kualitas tinggi</p>
            </div>
            <div class="bg-gray-50 rounded-2xl p-6 hover:shadow-md transition-shadow">
                <div class="w-12 h-12 bg-primary-100 rounded-xl flex items-center justify-center mb-4">
                    <svg class="w-6 h-6 text-primary-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 10h18M7 15h1m4 0h1m-7 4h12a3 3 0 003-3V8a3 3 0 00-3-3H6a3 3 0 00-3 3v8a3 3 0 003 3z"></path></svg>
                </div>
                <h3 class="font-semibold text-gray-900 mb-2">Pembayaran Aman</h3>
                <p class="text-gray-600 text-sm">Berbagai metode pembayaran aman melalui Xendit</p>
            </div>
            <div class="bg-gray-50 rounded-2xl p-6 hover:shadow-md transition-shadow">
                <div class="w-12 h-12 bg-primary-100 rounded-xl flex items-center justify-center mb-4">
                    <svg class="w-6 h-6 text-primary-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M18.364 5.636l-3.536 3.536m0 5.656l3.536 3.536M9.172 9.172L5.636 5.636m3.536 9.192l-3.536 3.536M21 12a9 9 0 11-18 0 9 9 0 0118 0zm-5 0a4 4 0 11-8 0 4 4 0 018 0z"></path></svg>
                </div>
                <h3 class="font-semibold text-gray-900 mb-2">Layanan 24/7</h3>
                <p class="text-gray-600 text-sm">Tim support siap membantu Anda kapan saja</p>
            </div>
        </div>
    </div>
</section>

<!-- Featured Products -->
<section class="py-20 bg-gray-50">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="text-center mb-12">
            <span class="text-primary-600 font-semibold text-sm uppercase tracking-wider">Produk Unggulan</span>
            <h2 class="text-3xl md:text-4xl font-bold text-gray-900 mt-2">Ikan Teri Terlaris Kami</h2>
            <p class="text-gray-600 mt-4 max-w-2xl mx-auto">Pilihan terbaik ikan teri berkualitas premium yang paling diminati pelanggan kami</p>
        </div>
        
        <div class="grid sm:grid-cols-2 lg:grid-cols-4 gap-6">
            @forelse($featuredProducts as $product)
            <div class="group bg-white rounded-2xl shadow-sm hover:shadow-xl transition-all duration-300 overflow-hidden">
                <div class="relative aspect-square overflow-hidden bg-gradient-to-br from-primary-100 to-primary-50">
                    @if($product->image)
                    <img src="{{ $product->image_url }}" alt="{{ $product->name }}" class="w-full h-full object-cover group-hover:scale-110 transition-transform duration-500">
                    @else
                    <div class="absolute inset-0 flex items-center justify-center"><span class="text-6xl">🐟</span></div>
                    @endif
                    @if($product->is_featured)
                    <div class="absolute top-3 left-3 bg-accent-500 text-white text-xs font-semibold px-3 py-1 rounded-full">Best Seller</div>
                    @endif
                    @if($product->has_discount)
                    <div class="absolute top-3 right-3 bg-red-500 text-white text-xs font-semibold px-3 py-1 rounded-full">Diskon {{ number_format($product->discount_percent, 0, ',', '.') }}%</div>
                    @endif
                </div>
                <div class="p-5">
                    <span class="text-primary-600 text-xs font-medium">{{ $product->category->name ?? 'Kategori' }}</span>
                    <h3 class="font-semibold text-gray-900 mt-1 group-hover:text-primary-600 transition-colors">
                        <a href="{{ route('products.show', $product->slug) }}">{{ $product->name }}</a>
                    </h3>
                    <p class="text-gray-500 text-sm mt-1 line-clamp-2">{{ $product->short_description }}</p>
                    <div class="flex items-center justify-between mt-4">
                        <div>
                            <div class="text-lg font-bold text-primary-700">{{ $product->formatted_price_per_kg }}</div>
                            <div class="text-xs text-gray-500">{{ $product->formatted_price_per_gram }}</div>
                        </div>
                        @auth
                        <form action="{{ route('cart.add', $product) }}" method="POST">
                            @csrf
                            <input type="hidden" name="unit" value="gram">
                            <input type="hidden" name="amount" value="{{ $product->weight }}">
                            <button type="submit" class="w-10 h-10 bg-primary-100 hover:bg-primary-600 text-primary-600 hover:text-white rounded-full flex items-center justify-center transition-colors">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6v6m0 0v6m0-6h6m-6 0H6"></path></svg>
                            </button>
                        </form>
                        @else
                        <a href="{{ route('login') }}" class="w-10 h-10 bg-primary-100 hover:bg-primary-600 text-primary-600 hover:text-white rounded-full flex items-center justify-center transition-colors">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6v6m0 0v6m0-6h6m-6 0H6"></path></svg>
                        </a>
                        @endauth
                    </div>
                </div>
            </div>
            @empty
            <div class="col-span-full bg-white rounded-2xl shadow-sm p-10 text-center">
                <div class="text-6xl mb-4">🐟</div>
                <div class="text-lg font-semibold text-gray-900">Belum ada produk best seller</div>
                <div class="text-sm text-gray-600 mt-1">Aktifkan Best Seller di admin agar tampil di halaman ini.</div>
            </div>
            @endforelse
        </div>
        
        <div class="text-center mt-10">
            <a href="{{ route('products.index') }}" class="inline-flex items-center px-6 py-3 border-2 border-primary-600 text-primary-600 font-semibold rounded-xl hover:bg-primary-600 hover:text-white transition-all">
                Lihat Semua Produk
                <svg class="w-5 h-5 ml-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 8l4 4m0 0l-4 4m4-4H3"></path></svg>
            </a>
        </div>
    </div>
</section>

<!-- Categories -->
<section class="py-20 bg-primary-700">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="text-center mb-12">
            <span class="text-accent-400 font-semibold text-sm uppercase tracking-wider">Kategori</span>
            <h2 class="text-3xl md:text-4xl font-bold text-white mt-2">Jelajahi Produk Kami</h2>
        </div>
        <div class="grid sm:grid-cols-2 lg:grid-cols-4 gap-6">
            @forelse($categories as $cat)
            <a href="{{ route('products.category', $cat->slug) }}" class="group bg-white/10 hover:bg-white rounded-2xl p-6 transition-all duration-300 border border-white/20 hover:border-transparent">
                <div class="text-4xl mb-4">🐟</div>
                <h3 class="font-semibold text-white group-hover:text-primary-700 text-lg">{{ $cat->name }}</h3>
                <p class="text-primary-200 group-hover:text-gray-600 text-sm mt-1">{{ $cat->description }}</p>
                <div class="flex items-center justify-between mt-4">
                    <span class="text-primary-300 group-hover:text-primary-600 text-sm">{{ $cat->products_count }} Produk</span>
                    <div class="w-8 h-8 bg-white/10 group-hover:bg-primary-100 rounded-full flex items-center justify-center transition-colors">
                        <svg class="w-4 h-4 text-white group-hover:text-primary-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"></path></svg>
                    </div>
                </div>
            </a>
            @empty
            @php $defaultCats = [['name'=>'Teri Medan','desc'=>'Teri premium Sumatera'],['name'=>'Teri Nasi','desc'=>'Teri kecil untuk nasi'],['name'=>'Teri Jengki','desc'=>'Teri ukuran sedang'],['name'=>'Teri Kering','desc'=>'Teri tahan lama']]; @endphp
            @foreach($defaultCats as $cat)
            <div class="group bg-white/10 hover:bg-white rounded-2xl p-6 transition-all duration-300 border border-white/20 hover:border-transparent">
                <div class="text-4xl mb-4">🐟</div>
                <h3 class="font-semibold text-white group-hover:text-primary-700 text-lg">{{ $cat['name'] }}</h3>
                <p class="text-primary-200 group-hover:text-gray-600 text-sm mt-1">{{ $cat['desc'] }}</p>
            </div>
            @endforeach
            @endforelse
        </div>
    </div>
</section>

<!-- Gallery -->
<section class="py-20 bg-white">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="text-center mb-12">
            <span class="text-primary-600 font-semibold text-sm uppercase tracking-wider">Galeri</span>
            <h2 class="text-3xl md:text-4xl font-bold text-gray-900 mt-2">Gallery Foto Kelompok Usaha Bersama Bahari</h2>
            <p class="text-gray-600 mt-4 max-w-2xl mx-auto">Dokumentasi suasana pesisir dan pulau-pulau yang menjadi inspirasi cita rasa laut kami.</p>
        </div>
        @php
            $gallery = [
                asset('images/gallery/gallery-1.jpg'),
                asset('images/gallery/gallery-2.jpg'),
                asset('images/gallery/gallery-3.jpg'),
                asset('images/gallery/gallery-4.jpg'),
                asset('images/gallery/gallery-5.jpg'),
                asset('images/gallery/gallery-6.jpg'),
                asset('images/gallery/gallery-7.jpg'),
                asset('images/gallery/gallery-8.jpg'),
            ];
        @endphp
        <div class="grid grid-cols-2 md:grid-cols-4 gap-4">
            @foreach($gallery as $img)
                <div class="aspect-square rounded-2xl overflow-hidden bg-gray-100">
                    <img src="{{ $img }}" alt="Galeri pulau" class="w-full h-full object-cover hover:scale-105 transition-transform duration-500">
                </div>
            @endforeach
        </div>
    </div>
</section>

<!-- Testimonials -->
<section class="py-20 bg-gray-50">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="text-center mb-12">
            <span class="text-primary-600 font-semibold text-sm uppercase tracking-wider">Testimoni</span>
            <h2 class="text-3xl md:text-4xl font-bold text-gray-900 mt-2">Apa Kata Pelanggan Kami</h2>
        </div>
        <div class="grid md:grid-cols-3 gap-8">
            @php $testimonials = [['name'=>'Bu Siti','loc'=>'Surabaya','text'=>'Ikan teri dari Kelompok Usaha Bersama Bahari sangat segar dan berkualitas! Cocok banget untuk masakan sambal teri.'],['name'=>'Pak Hendra','loc'=>'Jakarta','text'=>'Sudah langganan 2 tahun. Pengiriman cepat, packaging rapi, dan kualitas selalu konsisten.'],['name'=>'Mbak Dewi','loc'=>'Bandung','text'=>'Harga sangat bersaing dengan kualitas premium. Pelayanan ramah dan responsif.']]; @endphp
            @foreach($testimonials as $review)
            <div class="bg-white rounded-2xl p-6 shadow-sm">
                <div class="flex items-center space-x-1 mb-4">
                    @for($i = 0; $i < 5; $i++)<svg class="w-5 h-5 text-yellow-400" fill="currentColor" viewBox="0 0 20 20"><path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"></path></svg>@endfor
                </div>
                <p class="text-gray-600 mb-4">"{{ $review['text'] }}"</p>
                <div class="flex items-center space-x-3">
                    <div class="w-10 h-10 bg-primary-100 rounded-full flex items-center justify-center"><span class="text-primary-700 font-semibold">{{ substr($review['name'], 0, 1) }}</span></div>
                    <div><div class="font-semibold text-gray-900">{{ $review['name'] }}</div><div class="text-sm text-gray-500">{{ $review['loc'] }}</div></div>
                </div>
            </div>
            @endforeach
        </div>
    </div>
</section>

<!-- CTA Section -->
<section class="py-20 bg-gradient-to-r from-primary-600 to-primary-700">
    <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 text-center">
        <h2 class="text-3xl md:text-4xl font-bold text-white mb-4">Siap Menikmati Ikan Teri Berkualitas?</h2>
        <p class="text-xl text-primary-100 mb-8">Daftar sekarang dan dapatkan diskon 10% untuk pembelian pertama!</p>
        <div class="flex flex-col sm:flex-row gap-4 justify-center">
            <a href="{{ route('register') }}" class="inline-flex items-center justify-center px-8 py-4 bg-white text-primary-700 font-semibold rounded-xl hover:bg-gray-100 transition-all shadow-lg">Daftar Sekarang</a>
            <a href="{{ route('contact') }}" class="inline-flex items-center justify-center px-8 py-4 border-2 border-white/30 text-white font-semibold rounded-xl hover:bg-white/10 transition-all">Hubungi Kami</a>
        </div>
    </div>
</section>
@endsection
