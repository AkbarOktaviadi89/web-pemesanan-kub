@extends('layouts.admin')
@section('title', 'Kelola Kategori - Admin')
@section('content')
<div class="space-y-6">
    <div class="flex items-center justify-between"><h1 class="text-2xl font-bold text-gray-900">Kelola Kategori</h1><a href="{{ route('admin.categories.create') }}" class="bg-primary-600 hover:bg-primary-700 text-white font-medium py-2 px-4 rounded-lg">+ Tambah Kategori</a></div>
    <div class="bg-white rounded-2xl shadow-sm overflow-hidden">
        <table class="w-full"><thead class="bg-gray-50"><tr><th class="px-6 py-3 text-left text-xs font-semibold text-gray-600 uppercase">Kategori</th><th class="px-6 py-3 text-left text-xs font-semibold text-gray-600 uppercase">Deskripsi</th><th class="px-6 py-3 text-left text-xs font-semibold text-gray-600 uppercase">Jumlah Produk</th><th class="px-6 py-3 text-left text-xs font-semibold text-gray-600 uppercase">Status</th><th class="px-6 py-3 text-left text-xs font-semibold text-gray-600 uppercase">Aksi</th></tr></thead>
        <tbody class="divide-y divide-gray-100">@forelse($categories as $cat)<tr class="hover:bg-gray-50"><td class="px-6 py-4 font-medium text-gray-900">{{ $cat->name }}</td><td class="px-6 py-4 text-sm text-gray-600">{{ Str::limit($cat->description, 50) }}</td><td class="px-6 py-4 text-sm text-gray-600">{{ $cat->products_count }} produk</td><td class="px-6 py-4"><span class="inline-flex px-2 py-1 text-xs font-semibold rounded-full {{ $cat->is_active ? 'bg-green-100 text-green-700' : 'bg-gray-100 text-gray-700' }}">{{ $cat->is_active ? 'Aktif' : 'Nonaktif' }}</span></td><td class="px-6 py-4"><div class="flex items-center space-x-2"><a href="{{ route('admin.categories.edit', $cat) }}" class="text-primary-600 hover:text-primary-700 text-sm font-medium">Edit</a><form action="{{ route('admin.categories.destroy', $cat) }}" method="POST" onsubmit="return confirm('Hapus kategori ini?')">@csrf @method('DELETE')<button type="submit" class="text-red-600 hover:text-red-700 text-sm font-medium">Hapus</button></form></div></td></tr>@empty<tr><td colspan="5" class="px-6 py-8 text-center text-gray-500">Belum ada kategori</td></tr>@endforelse</tbody></table>
        <div class="p-6 border-t border-gray-100">{{ $categories->links() }}</div>
    </div>
</div>
@endsection
