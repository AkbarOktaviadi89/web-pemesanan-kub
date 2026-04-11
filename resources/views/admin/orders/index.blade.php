@extends('layouts.admin')
@section('title', 'Kelola Pesanan - Admin')
@section('content')
<div class="space-y-6">
    <div class="flex items-center justify-between">
        <h1 class="text-2xl font-bold text-gray-900">Kelola Pesanan</h1>
        <a href="{{ route('admin.orders.create') }}" class="bg-primary-600 hover:bg-primary-700 text-white font-semibold py-2.5 px-4 rounded-xl">Tambah Offline</a>
    </div>
    <div class="bg-white rounded-2xl shadow-sm overflow-hidden">
        <div class="p-6 border-b border-gray-100">
            <form action="{{ route('admin.orders.index') }}" method="GET" class="flex flex-wrap gap-4">
                <input type="text" name="search" value="{{ request('search') }}" placeholder="Cari no. pesanan atau pelanggan..." class="px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-primary-500 w-64">
                <select name="channel" class="px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-primary-500">
                    <option value="">Semua Channel</option>
                    <option value="online" {{ request('channel') === 'online' ? 'selected' : '' }}>Online</option>
                    <option value="offline" {{ request('channel') === 'offline' ? 'selected' : '' }}>Offline</option>
                </select>
                <select name="status" class="px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-primary-500"><option value="">Semua Status</option>@foreach($statuses as $key => $label)<option value="{{ $key }}" {{ request('status') == $key ? 'selected' : '' }}>{{ $label }}</option>@endforeach</select>
                <button type="submit" class="bg-gray-100 hover:bg-gray-200 text-gray-700 font-medium py-2 px-4 rounded-lg">Filter</button>
            </form>
        </div>
        <div class="overflow-x-auto">
            <table class="w-full"><thead class="bg-gray-50"><tr><th class="px-6 py-3 text-left text-xs font-semibold text-gray-600 uppercase">No. Pesanan</th><th class="px-6 py-3 text-left text-xs font-semibold text-gray-600 uppercase">Pelanggan</th><th class="px-6 py-3 text-left text-xs font-semibold text-gray-600 uppercase">Channel</th><th class="px-6 py-3 text-left text-xs font-semibold text-gray-600 uppercase">Total</th><th class="px-6 py-3 text-left text-xs font-semibold text-gray-600 uppercase">Status</th><th class="px-6 py-3 text-left text-xs font-semibold text-gray-600 uppercase">Tanggal</th><th class="px-6 py-3 text-left text-xs font-semibold text-gray-600 uppercase">Aksi</th></tr></thead>
            <tbody class="divide-y divide-gray-100">
                @forelse($orders as $order)
                <tr class="hover:bg-gray-50"><td class="px-6 py-4 font-mono text-sm">{{ $order->order_number }}</td><td class="px-6 py-4"><p class="font-medium text-gray-900">{{ optional($order->user)->name ?? $order->customer_name ?? 'Guest' }}</p><p class="text-sm text-gray-500">{{ optional($order->user)->email ?? $order->customer_phone ?? '' }}</p></td><td class="px-6 py-4"><span class="inline-flex px-2 py-1 text-xs font-semibold rounded-full {{ ($order->channel ?? 'online') === 'offline' ? 'bg-gray-100 text-gray-700' : 'bg-blue-100 text-blue-700' }}">{{ ($order->channel ?? 'online') === 'offline' ? 'Offline' : 'Online' }}</span></td><td class="px-6 py-4 font-semibold">{{ $order->formatted_total }}</td><td class="px-6 py-4">@php $sc = ['pending'=>'yellow','paid'=>'blue','processing'=>'indigo','shipped'=>'purple','completed'=>'green','cancelled'=>'red','expired'=>'gray']; @endphp<span class="inline-flex px-2 py-1 text-xs font-semibold rounded-full bg-{{ $sc[$order->status] ?? 'gray' }}-100 text-{{ $sc[$order->status] ?? 'gray' }}-700">{{ $order->status_label }}</span></td><td class="px-6 py-4 text-sm text-gray-600">{{ $order->created_at->format('d M Y H:i') }}</td><td class="px-6 py-4"><a href="{{ route('admin.orders.show', $order) }}" class="text-primary-600 hover:text-primary-700 font-medium">Detail</a></td></tr>
                @empty<tr><td colspan="7" class="px-6 py-8 text-center text-gray-500">Belum ada pesanan</td></tr>@endforelse
            </tbody></table>
        </div>
        <div class="p-6 border-t border-gray-100">{{ $orders->withQueryString()->links() }}</div>
    </div>
</div>
@endsection
