@extends('layouts.admin')
@section('title', 'Laporan - Admin')
@section('content')
<div class="space-y-6">
    <h1 class="text-2xl font-bold text-gray-900">Laporan Penjualan</h1>
    <div class="bg-white rounded-2xl shadow-sm p-6">
        <form action="{{ route('admin.reports.index') }}" method="GET" class="flex flex-wrap gap-4 items-end">
            <div><label class="block text-sm font-medium text-gray-700 mb-1">Dari Tanggal</label><input type="date" name="start_date" value="{{ $startDate }}" class="px-4 py-2 border border-gray-300 rounded-lg"></div>
            <div><label class="block text-sm font-medium text-gray-700 mb-1">Sampai Tanggal</label><input type="date" name="end_date" value="{{ $endDate }}" class="px-4 py-2 border border-gray-300 rounded-lg"></div>
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Channel</label>
                <select name="channel" class="px-4 py-2 border border-gray-300 rounded-lg">
                    <option value="" {{ empty($channel) ? 'selected' : '' }}>Semua</option>
                    <option value="online" {{ ($channel ?? '') === 'online' ? 'selected' : '' }}>Online</option>
                    <option value="offline" {{ ($channel ?? '') === 'offline' ? 'selected' : '' }}>Offline</option>
                </select>
            </div>
            <button type="submit" class="bg-primary-600 hover:bg-primary-700 text-white font-medium py-2 px-4 rounded-lg">Filter</button>
        </form>
    </div>
    <div class="grid md:grid-cols-3 gap-6">
        <div class="bg-white rounded-2xl shadow-sm p-6"><p class="text-sm text-gray-600">Total Penjualan</p><p class="text-3xl font-bold text-primary-700 mt-1">Rp {{ number_format($totalSales, 0, ',', '.') }}</p></div>
        <div class="bg-white rounded-2xl shadow-sm p-6"><p class="text-sm text-gray-600">Total Pesanan</p><p class="text-3xl font-bold text-gray-900 mt-1">{{ $totalOrders }}</p></div>
        <div class="bg-white rounded-2xl shadow-sm p-6"><p class="text-sm text-gray-600">Rata-rata Pesanan</p><p class="text-3xl font-bold text-gray-900 mt-1">Rp {{ number_format($averageOrder, 0, ',', '.') }}</p></div>
    </div>
    <div class="grid md:grid-cols-2 gap-6">
        <div class="bg-white rounded-2xl shadow-sm p-6">
            <p class="text-sm text-gray-600">Online</p>
            <p class="text-2xl font-bold text-gray-900 mt-1">Rp {{ number_format($onlineSales, 0, ',', '.') }}</p>
            <p class="text-sm text-gray-600 mt-1">{{ $onlineOrders }} pesanan</p>
        </div>
        <div class="bg-white rounded-2xl shadow-sm p-6">
            <p class="text-sm text-gray-600">Offline</p>
            <p class="text-2xl font-bold text-gray-900 mt-1">Rp {{ number_format($offlineSales, 0, ',', '.') }}</p>
            <p class="text-sm text-gray-600 mt-1">{{ $offlineOrders }} pesanan</p>
        </div>
    </div>
    <div class="bg-white rounded-2xl shadow-sm p-6">
        <h2 class="font-semibold text-gray-900 mb-4">Produk Terlaris</h2>
        <table class="w-full"><thead class="bg-gray-50"><tr><th class="px-4 py-2 text-left text-xs font-semibold text-gray-600">Produk</th><th class="px-4 py-2 text-left text-xs font-semibold text-gray-600">Terjual</th><th class="px-4 py-2 text-left text-xs font-semibold text-gray-600">Pendapatan</th></tr></thead>
        <tbody class="divide-y divide-gray-100">@forelse($topProducts as $product)<tr><td class="px-4 py-3">{{ $product->name }}</td><td class="px-4 py-3">{{ $product->total_sold ?? 0 }}</td><td class="px-4 py-3">Rp {{ number_format($product->total_revenue ?? 0, 0, ',', '.') }}</td></tr>@empty<tr><td colspan="3" class="px-4 py-8 text-center text-gray-500">Belum ada data</td></tr>@endforelse</tbody></table>
    </div>
</div>
@endsection
