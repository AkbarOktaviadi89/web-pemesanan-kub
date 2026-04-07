@extends('layouts.admin')
@section('title', 'Edit Kategori - Admin')
@section('content')
<div class="max-w-2xl mx-auto">
    <div class="flex items-center justify-between mb-6"><h1 class="text-2xl font-bold text-gray-900">Edit Kategori</h1><a href="{{ route('admin.categories.index') }}" class="text-gray-600 hover:text-gray-900">← Kembali</a></div>
    <div class="bg-white rounded-2xl shadow-sm p-6">
        <form action="{{ route('admin.categories.update', $category) }}" method="POST" enctype="multipart/form-data" class="space-y-6">@csrf @method('PUT')
            <div><label class="block text-sm font-medium text-gray-700 mb-1">Nama Kategori *</label><input type="text" name="name" value="{{ old('name', $category->name) }}" required class="w-full px-4 py-3 border border-gray-300 rounded-xl focus:ring-2 focus:ring-primary-500"></div>
            <div><label class="block text-sm font-medium text-gray-700 mb-1">Deskripsi</label><textarea name="description" rows="3" class="w-full px-4 py-3 border border-gray-300 rounded-xl focus:ring-2 focus:ring-primary-500">{{ old('description', $category->description) }}</textarea></div>
            <div><label class="block text-sm font-medium text-gray-700 mb-1">Gambar</label>@if($category->image)<img src="{{ $category->image_url }}" class="w-20 h-20 object-cover rounded-lg mb-2">@endif<input type="file" name="image" accept="image/*" class="w-full px-4 py-3 border border-gray-300 rounded-xl"></div>
            <label class="flex items-center"><input type="checkbox" name="is_active" value="1" {{ old('is_active', $category->is_active) ? 'checked' : '' }} class="h-4 w-4 text-primary-600 rounded"><span class="ml-2 text-sm text-gray-700">Aktif</span></label>
            <div class="flex justify-end space-x-4"><a href="{{ route('admin.categories.index') }}" class="px-6 py-3 border border-gray-300 text-gray-700 font-medium rounded-xl hover:bg-gray-50">Batal</a><button type="submit" class="px-6 py-3 bg-primary-600 text-white font-medium rounded-xl hover:bg-primary-700">Update</button></div>
        </form>
    </div>
</div>
@endsection
