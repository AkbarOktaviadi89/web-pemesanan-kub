@extends('layouts.app')

@section('title', 'Pembayaran Gagal - Kelompok Usaha Bersama Bahari')

@section('content')
<section class="py-20">
    <div class="max-w-lg mx-auto px-4 text-center">
        <div class="w-20 h-20 bg-red-100 rounded-full flex items-center justify-center mx-auto mb-6">
            <svg class="w-10 h-10 text-red-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path></svg>
        </div>
        <h1 class="text-3xl font-bold text-gray-900 mb-2">Pembayaran Gagal</h1>
        <p class="text-gray-600 mb-6">Maaf, pembayaran Anda tidak berhasil. Silakan coba lagi atau hubungi customer service kami.</p>
        
        <div class="bg-white rounded-2xl shadow-sm p-6 text-left mb-6">
            <div class="flex justify-between mb-3"><span class="text-gray-600">No. Pesanan</span><span class="font-semibold">{{ $order->order_number }}</span></div>
            <div class="flex justify-between"><span class="text-gray-600">Status</span><span class="inline-flex px-3 py-1 text-sm font-semibold rounded-full bg-red-100 text-red-700">{{ $order->status_label }}</span></div>
        </div>
        
        <div class="flex flex-col sm:flex-row gap-4 justify-center">
            <a href="{{ route('customer.orders') }}" class="inline-flex items-center justify-center px-6 py-3 bg-primary-600 text-white font-semibold rounded-xl hover:bg-primary-700">Lihat Pesanan Saya</a>
            <a href="{{ route('contact') }}" class="inline-flex items-center justify-center px-6 py-3 border border-gray-300 text-gray-700 font-semibold rounded-xl hover:bg-gray-50">Hubungi Kami</a>
        </div>
    </div>
</section>
@endsection
