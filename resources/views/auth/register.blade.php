@extends('layouts.app')

@section('title', 'Daftar - Kelompok Usaha Bersama Bahari')

@section('content')
<div class="min-h-screen bg-gradient-to-br from-primary-700 via-primary-600 to-primary-800 flex items-center justify-center py-12 px-4">
    <div class="max-w-md w-full">
        <div class="text-center mb-8">
            <a href="{{ route('home') }}" class="inline-flex items-center space-x-3"><div class="w-12 h-12 bg-white/10 backdrop-blur-sm rounded-2xl flex items-center justify-center"><span class="text-2xl">🐟</span></div><span class="text-2xl font-bold text-white">Kelompok Usaha Bersama Bahari</span></a>
            <p class="mt-3 text-primary-200">Daftar akun baru</p>
        </div>
        <div class="bg-white rounded-3xl shadow-2xl p-8">
            <form method="POST" action="{{ route('register') }}" class="space-y-5">
                @csrf
                <div><label class="block text-sm font-medium text-gray-700 mb-2">Nama Lengkap</label><input name="name" type="text" required value="{{ old('name') }}" class="block w-full px-4 py-3 border border-gray-300 rounded-xl focus:ring-2 focus:ring-primary-500 @error('name') border-red-500 @enderror" placeholder="Nama lengkap Anda">@error('name')<p class="mt-1 text-sm text-red-600">{{ $message }}</p>@enderror</div>
                <div><label class="block text-sm font-medium text-gray-700 mb-2">Email</label><input name="email" type="email" required value="{{ old('email') }}" class="block w-full px-4 py-3 border border-gray-300 rounded-xl focus:ring-2 focus:ring-primary-500 @error('email') border-red-500 @enderror" placeholder="nama@email.com">@error('email')<p class="mt-1 text-sm text-red-600">{{ $message }}</p>@enderror</div>
                <div><label class="block text-sm font-medium text-gray-700 mb-2">Nomor Telepon</label><input name="phone" type="text" value="{{ old('phone') }}" class="block w-full px-4 py-3 border border-gray-300 rounded-xl focus:ring-2 focus:ring-primary-500" placeholder="08xxxxxxxxxx"></div>
                <div><label class="block text-sm font-medium text-gray-700 mb-2">Password</label><input name="password" type="password" required class="block w-full px-4 py-3 border border-gray-300 rounded-xl focus:ring-2 focus:ring-primary-500 @error('password') border-red-500 @enderror" placeholder="Minimal 8 karakter">@error('password')<p class="mt-1 text-sm text-red-600">{{ $message }}</p>@enderror</div>
                <div><label class="block text-sm font-medium text-gray-700 mb-2">Konfirmasi Password</label><input name="password_confirmation" type="password" required class="block w-full px-4 py-3 border border-gray-300 rounded-xl focus:ring-2 focus:ring-primary-500" placeholder="Ulangi password"></div>
                <button type="submit" class="w-full bg-primary-600 hover:bg-primary-700 text-white font-semibold py-3 px-4 rounded-xl transition-colors">Daftar</button>
            </form>
            <p class="mt-6 text-center text-sm text-gray-600">Sudah punya akun? <a href="{{ route('login') }}" class="text-primary-600 font-semibold hover:underline">Masuk</a></p>
        </div>
    </div>
</div>
@endsection
