@extends('layouts.app')

@section('title', 'Hubungi Kami - Kelompok Usaha Bersama Bahari')

@section('content')
<section class="bg-gradient-to-r from-primary-700 to-primary-600 py-16">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 text-center">
        <h1 class="text-4xl font-bold text-white">Hubungi Kami</h1>
        <p class="mt-4 text-primary-100">Kami siap membantu Anda</p>
    </div>
</section>

<section class="py-16">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="grid lg:grid-cols-2 gap-12">
            <div>
                <h2 class="text-2xl font-bold text-gray-900 mb-6">Informasi Kontak</h2>
                <div class="space-y-6">
                    <div class="flex items-start space-x-4"><div class="w-12 h-12 bg-primary-100 rounded-xl flex items-center justify-center flex-shrink-0"><svg class="w-6 h-6 text-primary-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"></path><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"></path></svg></div><div><h3 class="font-semibold text-gray-900">Alamat</h3><p class="text-gray-600">Pulau Pasaran, Kota Karang, Teluk Betung Timur, Bandar Lampung, Lampung, Indonesia</p></div></div>
                    <div class="flex items-start space-x-4"><div class="w-12 h-12 bg-primary-100 rounded-xl flex items-center justify-center flex-shrink-0"><svg class="w-6 h-6 text-primary-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z"></path></svg></div><div><h3 class="font-semibold text-gray-900">Telepon / WhatsApp</h3><p class="text-gray-600">+62 812-3456-7890</p></div></div>
                    <div class="flex items-start space-x-4"><div class="w-12 h-12 bg-primary-100 rounded-xl flex items-center justify-center flex-shrink-0"><svg class="w-6 h-6 text-primary-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"></path></svg></div><div><h3 class="font-semibold text-gray-900">Email</h3><p class="text-gray-600">cs@kubbahari.com</p></div></div>
                </div>
                <div class="mt-8"><h3 class="font-semibold text-gray-900 mb-4">Jam Operasional</h3><p class="text-gray-600">Senin - Sabtu: 08:00 - 17:00 WIB</p><p class="text-gray-600">Minggu: Tutup</p></div>
            </div>
            <div class="bg-white rounded-2xl shadow-sm p-8">
                <h2 class="text-2xl font-bold text-gray-900 mb-6">Kirim Pesan</h2>
                <form action="{{ route('contact.send') }}" method="POST" class="space-y-4">
                    @csrf
                    <div><label class="block text-sm font-medium text-gray-700 mb-1">Nama</label><input type="text" name="name" required class="w-full px-4 py-3 border border-gray-300 rounded-xl focus:ring-2 focus:ring-primary-500"></div>
                    <div><label class="block text-sm font-medium text-gray-700 mb-1">Email</label><input type="email" name="email" required class="w-full px-4 py-3 border border-gray-300 rounded-xl focus:ring-2 focus:ring-primary-500"></div>
                    <div><label class="block text-sm font-medium text-gray-700 mb-1">Subjek</label><input type="text" name="subject" required class="w-full px-4 py-3 border border-gray-300 rounded-xl focus:ring-2 focus:ring-primary-500"></div>
                    <div><label class="block text-sm font-medium text-gray-700 mb-1">Pesan</label><textarea name="message" rows="5" required class="w-full px-4 py-3 border border-gray-300 rounded-xl focus:ring-2 focus:ring-primary-500"></textarea></div>
                    <button type="submit" class="w-full bg-primary-600 hover:bg-primary-700 text-white font-semibold py-3 px-6 rounded-xl transition-colors">Kirim Pesan</button>
                </form>
            </div>
        </div>
    </div>
</section>
@endsection
