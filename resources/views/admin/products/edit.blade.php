@extends('layouts.admin')
@section('title', 'Edit Produk - Admin')
@section('content')
<div class="max-w-3xl mx-auto">
    <div class="flex items-center justify-between mb-6"><h1 class="text-2xl font-bold text-gray-900">Edit Produk</h1><a href="{{ route('admin.products.index') }}" class="text-gray-600 hover:text-gray-900">← Kembali</a></div>
    <div class="bg-white rounded-2xl shadow-sm p-6">
        <form action="{{ route('admin.products.update', $product) }}" method="POST" enctype="multipart/form-data" class="space-y-6">
            @csrf @method('PUT')
            <div class="grid md:grid-cols-2 gap-6">
                <div class="md:col-span-2"><label class="block text-sm font-medium text-gray-700 mb-1">Nama Produk *</label><input type="text" name="name" value="{{ old('name', $product->name) }}" required class="w-full px-4 py-3 border border-gray-300 rounded-xl focus:ring-2 focus:ring-primary-500">@error('name')<p class="text-red-500 text-sm mt-1">{{ $message }}</p>@enderror</div>
                <div><label class="block text-sm font-medium text-gray-700 mb-1">Kategori *</label><select name="category_id" required class="w-full px-4 py-3 border border-gray-300 rounded-xl focus:ring-2 focus:ring-primary-500">@foreach($categories as $cat)<option value="{{ $cat->id }}" {{ old('category_id', $product->category_id) == $cat->id ? 'selected' : '' }}>{{ $cat->name }}</option>@endforeach</select></div>
                <div><label class="block text-sm font-medium text-gray-700 mb-1">Harga (Rp) *</label><input type="number" name="price" value="{{ old('price', $product->price) }}" required min="0" class="w-full px-4 py-3 border border-gray-300 rounded-xl focus:ring-2 focus:ring-primary-500"></div>
                <div><label class="block text-sm font-medium text-gray-700 mb-1">Diskon (%)</label><input type="number" name="discount_percent" value="{{ old('discount_percent', $product->discount_percent ?? 0) }}" min="0" max="100" step="0.01" class="w-full px-4 py-3 border border-gray-300 rounded-xl focus:ring-2 focus:ring-primary-500">@error('discount_percent')<p class="text-red-500 text-sm mt-1">{{ $message }}</p>@enderror</div>
                <div><label class="block text-sm font-medium text-gray-700 mb-1">Stok *</label><input type="number" name="stock" value="{{ old('stock', $product->stock) }}" required min="0" class="w-full px-4 py-3 border border-gray-300 rounded-xl focus:ring-2 focus:ring-primary-500"></div>
                <div><label class="block text-sm font-medium text-gray-700 mb-1">Berat (gram) *</label><input type="number" name="weight" value="{{ old('weight', $product->weight) }}" required min="1" class="w-full px-4 py-3 border border-gray-300 rounded-xl focus:ring-2 focus:ring-primary-500"></div>
                <div class="md:col-span-2"><label class="block text-sm font-medium text-gray-700 mb-1">Deskripsi Singkat</label><input type="text" name="short_description" value="{{ old('short_description', $product->short_description) }}" maxlength="500" class="w-full px-4 py-3 border border-gray-300 rounded-xl focus:ring-2 focus:ring-primary-500"></div>
                <div class="md:col-span-2"><label class="block text-sm font-medium text-gray-700 mb-1">Deskripsi Lengkap</label><textarea name="description" rows="4" class="w-full px-4 py-3 border border-gray-300 rounded-xl focus:ring-2 focus:ring-primary-500">{{ old('description', $product->description) }}</textarea></div>
                <div class="md:col-span-2">
                    <label class="block text-sm font-medium text-gray-700 mb-1">Gambar Produk</label>
                    @if($product->image)<div class="mb-2"><img src="{{ $product->image_url }}" class="w-24 h-24 object-cover rounded-lg"></div>@endif
                    <input type="file" name="image" accept="image/*" class="w-full px-4 py-3 border border-gray-300 rounded-xl">
                </div>
                <div class="flex items-center space-x-6">
                    <label class="flex items-center"><input type="checkbox" name="is_active" value="1" {{ old('is_active', $product->is_active) ? 'checked' : '' }} class="h-4 w-4 text-primary-600 rounded"><span class="ml-2 text-sm text-gray-700">Aktif</span></label>
                    <label class="flex items-center"><input type="checkbox" name="is_featured" value="1" {{ old('is_featured', $product->is_featured) ? 'checked' : '' }} class="h-4 w-4 text-primary-600 rounded"><span class="ml-2 text-sm text-gray-700">Best Seller</span></label>
                </div>
            </div>
            <div class="flex justify-end space-x-4"><a href="{{ route('admin.products.index') }}" class="px-6 py-3 border border-gray-300 text-gray-700 font-medium rounded-xl hover:bg-gray-50">Batal</a><button type="submit" class="px-6 py-3 bg-primary-600 text-white font-medium rounded-xl hover:bg-primary-700">Update Produk</button></div>
        </form>
    </div>
</div>
@endsection
