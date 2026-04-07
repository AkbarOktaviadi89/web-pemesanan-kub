@extends('layouts.admin')
@section('title', 'Pelanggan - Admin')
@section('content')
<div class="space-y-6">
    <h1 class="text-2xl font-bold text-gray-900">Daftar Pelanggan</h1>
    <div class="bg-white rounded-2xl shadow-sm overflow-hidden">
        <table class="w-full"><thead class="bg-gray-50"><tr><th class="px-6 py-3 text-left text-xs font-semibold text-gray-600 uppercase">Pelanggan</th><th class="px-6 py-3 text-left text-xs font-semibold text-gray-600 uppercase">Kontak</th><th class="px-6 py-3 text-left text-xs font-semibold text-gray-600 uppercase">Total Pesanan</th><th class="px-6 py-3 text-left text-xs font-semibold text-gray-600 uppercase">Bergabung</th></tr></thead>
        <tbody class="divide-y divide-gray-100">@forelse($customers as $customer)<tr class="hover:bg-gray-50"><td class="px-6 py-4"><div class="flex items-center space-x-3"><div class="w-10 h-10 bg-primary-100 rounded-full flex items-center justify-center"><span class="text-primary-700 font-semibold">{{ substr($customer->name, 0, 1) }}</span></div><div><p class="font-medium text-gray-900">{{ $customer->name }}</p></div></div></td><td class="px-6 py-4"><p class="text-sm text-gray-900">{{ $customer->email }}</p><p class="text-sm text-gray-500">{{ $customer->phone ?? '-' }}</p></td><td class="px-6 py-4 text-sm">{{ $customer->orders_count }} pesanan</td><td class="px-6 py-4 text-sm text-gray-600">{{ $customer->created_at->format('d M Y') }}</td></tr>@empty<tr><td colspan="4" class="px-6 py-8 text-center text-gray-500">Belum ada pelanggan</td></tr>@endforelse</tbody></table>
        <div class="p-6 border-t border-gray-100">{{ $customers->links() }}</div>
    </div>
</div>
@endsection
