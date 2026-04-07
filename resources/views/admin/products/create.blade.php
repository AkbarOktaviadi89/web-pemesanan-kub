@extends('layouts.admin')
@section('title', 'Tambah Produk - Admin')
@section('content')
<div class="max-w-3xl mx-auto">
    <div class="flex items-center justify-between mb-6"><h1 class="text-2xl font-bold text-gray-900">Tambah Produk</h1><a href="{{ route('admin.products.index') }}" class="text-gray-600 hover:text-gray-900">← Kembali</a></div>
    <div class="bg-white rounded-2xl shadow-sm p-6">
        <form action="{{ route('admin.products.store') }}" method="POST" enctype="multipart/form-data" class="space-y-6">
            @csrf
            <div class="grid md:grid-cols-2 gap-6">
                <div class="md:col-span-2"><label class="block text-sm font-medium text-gray-700 mb-1">Nama Produk *</label><input type="text" name="name" value="{{ old('name') }}" required class="w-full px-4 py-3 border border-gray-300 rounded-xl focus:ring-2 focus:ring-primary-500 @error('name') border-red-500 @enderror">@error('name')<p class="text-red-500 text-sm mt-1">{{ $message }}</p>@enderror</div>
                <div><label class="block text-sm font-medium text-gray-700 mb-1">Kategori *</label><select name="category_id" required class="w-full px-4 py-3 border border-gray-300 rounded-xl focus:ring-2 focus:ring-primary-500"><option value="">Pilih Kategori</option>@foreach($categories as $cat)<option value="{{ $cat->id }}" {{ old('category_id') == $cat->id ? 'selected' : '' }}>{{ $cat->name }}</option>@endforeach</select>@error('category_id')<p class="text-red-500 text-sm mt-1">{{ $message }}</p>@enderror</div>
                <div><label class="block text-sm font-medium text-gray-700 mb-1">Harga (Rp) *</label><input type="number" name="price" value="{{ old('price') }}" required min="0" class="w-full px-4 py-3 border border-gray-300 rounded-xl focus:ring-2 focus:ring-primary-500">@error('price')<p class="text-red-500 text-sm mt-1">{{ $message }}</p>@enderror</div>
                <div><label class="block text-sm font-medium text-gray-700 mb-1">Diskon (%)</label><input type="number" name="discount_percent" value="{{ old('discount_percent', 0) }}" min="0" max="100" step="0.01" class="w-full px-4 py-3 border border-gray-300 rounded-xl focus:ring-2 focus:ring-primary-500">@error('discount_percent')<p class="text-red-500 text-sm mt-1">{{ $message }}</p>@enderror</div>
                <div><label class="block text-sm font-medium text-gray-700 mb-1">Stok *</label><input type="number" name="stock" value="{{ old('stock', 0) }}" required min="0" class="w-full px-4 py-3 border border-gray-300 rounded-xl focus:ring-2 focus:ring-primary-500">@error('stock')<p class="text-red-500 text-sm mt-1">{{ $message }}</p>@enderror</div>
                <div><label class="block text-sm font-medium text-gray-700 mb-1">Berat (gram) *</label><input type="number" name="weight" value="{{ old('weight') }}" required min="1" class="w-full px-4 py-3 border border-gray-300 rounded-xl focus:ring-2 focus:ring-primary-500">@error('weight')<p class="text-red-500 text-sm mt-1">{{ $message }}</p>@enderror</div>
                <div class="md:col-span-2"><label class="block text-sm font-medium text-gray-700 mb-1">Deskripsi Singkat</label><input type="text" name="short_description" value="{{ old('short_description') }}" maxlength="500" class="w-full px-4 py-3 border border-gray-300 rounded-xl focus:ring-2 focus:ring-primary-500"></div>
                <div class="md:col-span-2"><label class="block text-sm font-medium text-gray-700 mb-1">Deskripsi Lengkap</label><textarea name="description" rows="4" class="w-full px-4 py-3 border border-gray-300 rounded-xl focus:ring-2 focus:ring-primary-500">{{ old('description') }}</textarea></div>
                <div class="md:col-span-2"><label class="block text-sm font-medium text-gray-700 mb-1">Gambar Produk</label><input type="file" name="image" accept="image/*" class="w-full px-4 py-3 border border-gray-300 rounded-xl focus:ring-2 focus:ring-primary-500">@error('image')<p class="text-red-500 text-sm mt-1">{{ $message }}</p>@enderror</div>
                <div class="flex items-center space-x-6">
                    <label class="flex items-center"><input type="checkbox" name="is_active" value="1" {{ old('is_active', true) ? 'checked' : '' }} class="h-4 w-4 text-primary-600 rounded"><span class="ml-2 text-sm text-gray-700">Aktif</span></label>
                    <label class="flex items-center"><input type="checkbox" name="is_featured" value="1" {{ old('is_featured') ? 'checked' : '' }} class="h-4 w-4 text-primary-600 rounded"><span class="ml-2 text-sm text-gray-700">Best Seller</span></label>
                </div>
            </div>
            <div class="flex justify-end space-x-4"><a href="{{ route('admin.products.index') }}" class="px-6 py-3 border border-gray-300 text-gray-700 font-medium rounded-xl hover:bg-gray-50">Batal</a><button type="submit" class="px-6 py-3 bg-primary-600 text-white font-medium rounded-xl hover:bg-primary-700">Simpan Produk</button></div>
        </form>
    </div>
</div>
@endsection
