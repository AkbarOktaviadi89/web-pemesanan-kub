@extends('layouts.app')

@section('title', 'Tentang Kami - Kelompok Usaha Bersama Bahari')

@section('content')
<section class="bg-gradient-to-r from-primary-700 to-primary-600 py-16">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 text-center">
        <h1 class="text-4xl font-bold text-white">Tentang Kami</h1>
        <p class="mt-4 text-primary-100 max-w-2xl mx-auto">Mengenal lebih dekat Kelompok Usaha Bersama Bahari</p>
    </div>
</section>

<section class="py-16">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="grid lg:grid-cols-2 gap-12 items-center">
            <div>
                <span class="text-primary-600 font-semibold text-sm uppercase tracking-wider">Cerita Kami</span>
                <h2 class="text-3xl font-bold text-gray-900 mt-2">Kelompok Usaha Bersama Bahari - Ikan Teri Berkualitas dari Nelayan Tradisional</h2>
                <p class="mt-4 text-gray-600 leading-relaxed">Kelompok Usaha Bersama Bahari didirikan oleh para nelayan tradisional di pesisir Lamongan, Jawa Timur. Kami berkomitmen untuk menyediakan ikan teri berkualitas premium dengan harga yang adil bagi nelayan dan konsumen.</p>
                <p class="mt-4 text-gray-600 leading-relaxed">Dengan pengalaman lebih dari 10 tahun dalam industri pengolahan ikan teri, kami memastikan setiap produk yang sampai ke tangan Anda adalah yang terbaik - segar, higienis, dan penuh cita rasa.</p>
                <div class="mt-8 grid grid-cols-3 gap-6">
                    <div class="text-center"><div class="text-3xl font-bold text-primary-600">10+</div><div class="text-sm text-gray-500">Tahun Pengalaman</div></div>
                    <div class="text-center"><div class="text-3xl font-bold text-primary-600">50+</div><div class="text-sm text-gray-500">Anggota Nelayan</div></div>
                    <div class="text-center"><div class="text-3xl font-bold text-primary-600">500+</div><div class="text-sm text-gray-500">Pelanggan Puas</div></div>
                </div>
            </div>
            <div class="bg-gradient-to-br from-primary-100 to-primary-50 rounded-3xl p-12 text-center"><span class="text-9xl">🐟</span></div>
        </div>
    </div>
</section>

<section class="py-16 bg-gray-50">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="text-center mb-12">
            <h2 class="text-3xl font-bold text-gray-900">Mengapa Memilih Kami?</h2>
        </div>
        <div class="grid md:grid-cols-3 gap-8">
            <div class="bg-white rounded-2xl p-6 shadow-sm"><div class="w-12 h-12 bg-primary-100 rounded-xl flex items-center justify-center mb-4"><svg class="w-6 h-6 text-primary-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"></path></svg></div><h3 class="font-semibold text-gray-900 mb-2">Kualitas Terjamin</h3><p class="text-gray-600 text-sm">Setiap produk melewati proses quality control yang ketat</p></div>
            <div class="bg-white rounded-2xl p-6 shadow-sm"><div class="w-12 h-12 bg-primary-100 rounded-xl flex items-center justify-center mb-4"><svg class="w-6 h-6 text-primary-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg></div><h3 class="font-semibold text-gray-900 mb-2">Harga Adil</h3><p class="text-gray-600 text-sm">Langsung dari nelayan, tanpa perantara berlebihan</p></div>
            <div class="bg-white rounded-2xl p-6 shadow-sm"><div class="w-12 h-12 bg-primary-100 rounded-xl flex items-center justify-center mb-4"><svg class="w-6 h-6 text-primary-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z"></path></svg></div><h3 class="font-semibold text-gray-900 mb-2">Pengiriman Cepat</h3><p class="text-gray-600 text-sm">Dikirim dalam kemasan khusus untuk menjaga kesegaran</p></div>
        </div>
    </div>
</section>
@endsection
