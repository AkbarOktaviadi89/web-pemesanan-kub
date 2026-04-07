@extends('layouts.admin')
@section('title', 'Kelola Produk - Admin')
@section('content')
<div class="space-y-6">
    <div class="flex items-center justify-between"><h1 class="text-2xl font-bold text-gray-900">Kelola Produk</h1><a href="{{ route('admin.products.create') }}" class="bg-primary-600 hover:bg-primary-700 text-white font-medium py-2 px-4 rounded-lg">+ Tambah Produk</a></div>
    <div class="bg-white rounded-2xl shadow-sm overflow-hidden">
        <div class="p-6 border-b border-gray-100">
            <form action="{{ route('admin.products.index') }}" method="GET" class="flex flex-wrap gap-4">
                <input type="text" name="search" value="{{ request('search') }}" placeholder="Cari produk..." class="px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-primary-500">
                <select name="category" class="px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-primary-500"><option value="">Semua Kategori</option>@foreach($categories as $cat)<option value="{{ $cat->id }}" {{ request('category') == $cat->id ? 'selected' : '' }}>{{ $cat->name }}</option>@endforeach</select>
                <button type="submit" class="bg-gray-100 hover:bg-gray-200 text-gray-700 font-medium py-2 px-4 rounded-lg">Filter</button>
            </form>
        </div>
        <div class="overflow-x-auto">
            <table class="w-full">
                <thead class="bg-gray-50"><tr><th class="px-6 py-3 text-left text-xs font-semibold text-gray-600 uppercase">Produk</th><th class="px-6 py-3 text-left text-xs font-semibold text-gray-600 uppercase">Kategori</th><th class="px-6 py-3 text-left text-xs font-semibold text-gray-600 uppercase">Harga</th><th class="px-6 py-3 text-left text-xs font-semibold text-gray-600 uppercase">Stok</th><th class="px-6 py-3 text-left text-xs font-semibold text-gray-600 uppercase">Status</th><th class="px-6 py-3 text-left text-xs font-semibold text-gray-600 uppercase">Aksi</th></tr></thead>
                <tbody class="divide-y divide-gray-100">
                    @forelse($products as $product)
                    <tr class="hover:bg-gray-50">
                        <td class="px-6 py-4"><div class="flex items-center space-x-3"><div class="w-12 h-12 bg-primary-100 rounded-lg flex items-center justify-center">@if($product->image)<img src="{{ $product->image_url }}" class="w-full h-full object-cover rounded-lg">@else<span class="text-xl">🐟</span>@endif</div><div><p class="font-medium text-gray-900">{{ $product->name }}</p>@if($product->is_featured)<span class="text-xs text-accent-500">★ Unggulan</span>@endif</div></div></td>
                        <td class="px-6 py-4"><span class="text-sm text-gray-600">{{ $product->category->name ?? '-' }}</span></td>
                        <td class="px-6 py-4"><span class="text-sm font-semibold text-gray-900">{{ $product->formatted_price }}</span></td>
                        <td class="px-6 py-4"><span class="text-sm {{ $product->stock < 10 ? 'text-red-600 font-semibold' : 'text-gray-600' }}">{{ $product->stock }}</span></td>
                        <td class="px-6 py-4"><span class="inline-flex px-2 py-1 text-xs font-semibold rounded-full {{ $product->is_active ? 'bg-green-100 text-green-700' : 'bg-gray-100 text-gray-700' }}">{{ $product->is_active ? 'Aktif' : 'Nonaktif' }}</span></td>
                        <td class="px-6 py-4"><div class="flex items-center space-x-2"><a href="{{ route('admin.products.edit', $product) }}" class="text-primary-600 hover:text-primary-700 text-sm font-medium">Edit</a><form action="{{ route('admin.products.destroy', $product) }}" method="POST" onsubmit="return confirm('Hapus produk ini?')">@csrf @method('DELETE')<button type="submit" class="text-red-600 hover:text-red-700 text-sm font-medium">Hapus</button></form></div></td>
                    </tr>
                    @empty
                    <tr><td colspan="6" class="px-6 py-8 text-center text-gray-500">Belum ada produk</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        <div class="p-6 border-t border-gray-100">{{ $products->withQueryString()->links() }}</div>
    </div>
</div>
@endsection
