@extends('layouts.admin')

@section('title', 'Dashboard Admin - Kelompok Usaha Bersama Bahari')

@section('content')
<div class="space-y-6">
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3"><div><h1 class="text-2xl font-bold text-gray-900">Dashboard</h1><p class="text-gray-600">Selamat datang kembali!</p></div><span class="text-sm text-gray-500">{{ now()->format('l, d F Y') }}</span></div>

    <!-- Stats -->
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6">
        <div class="bg-white rounded-2xl shadow-sm p-6 border border-gray-100"><div class="flex items-center justify-between"><div><p class="text-sm font-medium text-gray-600">Penjualan Hari Ini</p><p class="text-2xl font-bold text-gray-900 mt-1">Rp {{ number_format($todaySales, 0, ',', '.') }}</p></div><div class="w-12 h-12 bg-green-100 rounded-xl flex items-center justify-center"><svg class="w-6 h-6 text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg></div></div></div>
        <div class="bg-white rounded-2xl shadow-sm p-6 border border-gray-100"><div class="flex items-center justify-between"><div><p class="text-sm font-medium text-gray-600">Penjualan Bulan Ini</p><p class="text-2xl font-bold text-gray-900 mt-1">Rp {{ number_format($monthSales, 0, ',', '.') }}</p></div><div class="w-12 h-12 bg-blue-100 rounded-xl flex items-center justify-center"><svg class="w-6 h-6 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z"></path></svg></div></div></div>
        <div class="bg-white rounded-2xl shadow-sm p-6 border border-gray-100"><div class="flex items-center justify-between"><div><p class="text-sm font-medium text-gray-600">Total Pesanan</p><p class="text-2xl font-bold text-gray-900 mt-1">{{ number_format($totalOrders) }}</p></div><div class="w-12 h-12 bg-purple-100 rounded-xl flex items-center justify-center"><svg class="w-6 h-6 text-purple-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"></path></svg></div></div><p class="mt-2 text-sm text-yellow-600">{{ $pendingOrders }} pending</p></div>
        <div class="bg-white rounded-2xl shadow-sm p-6 border border-gray-100"><div class="flex items-center justify-between"><div><p class="text-sm font-medium text-gray-600">Total Pelanggan</p><p class="text-2xl font-bold text-gray-900 mt-1">{{ number_format($totalCustomers) }}</p></div><div class="w-12 h-12 bg-orange-100 rounded-xl flex items-center justify-center"><svg class="w-6 h-6 text-orange-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z"></path></svg></div></div></div>
    </div>

    <!-- Order Status -->
    <div class="grid grid-cols-2 sm:grid-cols-4 gap-4">
        <div class="bg-yellow-50 rounded-xl p-4 border border-yellow-200"><div class="flex items-center space-x-3"><div class="w-10 h-10 bg-yellow-100 rounded-lg flex items-center justify-center"><svg class="w-5 h-5 text-yellow-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg></div><div><p class="text-2xl font-bold text-yellow-700">{{ $pendingOrders }}</p><p class="text-xs text-yellow-600">Menunggu Bayar</p></div></div></div>
        <div class="bg-blue-50 rounded-xl p-4 border border-blue-200"><div class="flex items-center space-x-3"><div class="w-10 h-10 bg-blue-100 rounded-lg flex items-center justify-center"><svg class="w-5 h-5 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg></div><div><p class="text-2xl font-bold text-blue-700">{{ $paidOrders }}</p><p class="text-xs text-blue-600">Sudah Dibayar</p></div></div></div>
        <div class="bg-indigo-50 rounded-xl p-4 border border-indigo-200"><div class="flex items-center space-x-3"><div class="w-10 h-10 bg-indigo-100 rounded-lg flex items-center justify-center"><svg class="w-5 h-5 text-indigo-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 8h14M5 8a2 2 0 110-4h14a2 2 0 110 4M5 8v10a2 2 0 002 2h10a2 2 0 002-2V8"></path></svg></div><div><p class="text-2xl font-bold text-indigo-700">{{ $processingOrders }}</p><p class="text-xs text-indigo-600">Diproses</p></div></div></div>
        <div class="bg-purple-50 rounded-xl p-4 border border-purple-200"><div class="flex items-center space-x-3"><div class="w-10 h-10 bg-purple-100 rounded-lg flex items-center justify-center"><svg class="w-5 h-5 text-purple-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16V6a1 1 0 00-1-1H4a1 1 0 00-1 1v10a1 1 0 001 1h1"></path></svg></div><div><p class="text-2xl font-bold text-purple-700">{{ $shippedOrders }}</p><p class="text-xs text-purple-600">Dikirim</p></div></div></div>
    </div>

    <!-- Recent Orders -->
    <div class="bg-white rounded-2xl shadow-sm border border-gray-100 overflow-hidden">
        <div class="px-4 sm:px-6 py-4 border-b border-gray-100 flex items-center justify-between gap-3"><h2 class="text-lg font-semibold text-gray-900">Pesanan Terbaru</h2><a href="{{ route('admin.orders.index') }}" class="text-primary-600 hover:text-primary-700 text-sm font-medium whitespace-nowrap">Lihat Semua →</a></div>
        <div class="overflow-x-auto">
            <table class="w-full">
                <thead class="bg-gray-50"><tr><th class="px-6 py-3 text-left text-xs font-semibold text-gray-600 uppercase">No. Pesanan</th><th class="px-6 py-3 text-left text-xs font-semibold text-gray-600 uppercase">Pelanggan</th><th class="px-6 py-3 text-left text-xs font-semibold text-gray-600 uppercase">Total</th><th class="px-6 py-3 text-left text-xs font-semibold text-gray-600 uppercase">Status</th><th class="px-6 py-3 text-left text-xs font-semibold text-gray-600 uppercase">Tanggal</th><th class="px-6 py-3 text-left text-xs font-semibold text-gray-600 uppercase">Aksi</th></tr></thead>
                <tbody class="divide-y divide-gray-100">
                    @forelse($recentOrders as $order)
                    <tr class="hover:bg-gray-50">
                        <td class="px-6 py-4"><span class="font-mono text-sm text-gray-900">{{ $order->order_number }}</span></td>
                        <td class="px-6 py-4"><span class="text-sm text-gray-900">{{ $order->user->name ?? 'Guest' }}</span></td>
                        <td class="px-6 py-4"><span class="text-sm font-semibold text-gray-900">{{ $order->formatted_total }}</span></td>
                        <td class="px-6 py-4">@php $sc = ['pending'=>'yellow','paid'=>'blue','processing'=>'indigo','shipped'=>'purple','completed'=>'green','cancelled'=>'red','expired'=>'gray']; @endphp<span class="inline-flex px-2 py-1 text-xs font-semibold rounded-full bg-{{ $sc[$order->status] ?? 'gray' }}-100 text-{{ $sc[$order->status] ?? 'gray' }}-700">{{ $order->status_label }}</span></td>
                        <td class="px-6 py-4"><span class="text-sm text-gray-600">{{ $order->created_at->format('d M Y, H:i') }}</span></td>
                        <td class="px-6 py-4"><a href="{{ route('admin.orders.show', $order) }}" class="text-primary-600 hover:text-primary-700 text-sm font-medium">Detail</a></td>
                    </tr>
                    @empty
                    <tr><td colspan="6" class="px-6 py-8 text-center text-gray-500">Belum ada pesanan</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    @if($lowStockProducts->isNotEmpty())
    <div class="bg-red-50 rounded-2xl border border-red-200 p-6">
        <h3 class="text-red-800 font-semibold mb-2">⚠️ Peringatan Stok Menipis</h3>
        <div class="space-y-2">@foreach($lowStockProducts as $product)<div class="flex items-center justify-between bg-white rounded-lg px-4 py-2"><span class="text-sm text-gray-900">{{ $product->name }}</span><span class="text-sm font-semibold text-red-600">{{ $product->stock }} tersisa</span></div>@endforeach</div>
    </div>
    @endif
</div>
@endsection
