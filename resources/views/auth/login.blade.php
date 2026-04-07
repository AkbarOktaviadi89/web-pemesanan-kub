@extends('layouts.app')

@section('title', 'Masuk - Kelompok Usaha Bersama Bahari')

@section('content')
<div class="min-h-screen bg-gradient-to-br from-primary-700 via-primary-600 to-primary-800 flex items-center justify-center py-12 px-4">
    <div class="max-w-md w-full">
        <div class="text-center mb-8">
            <a href="{{ route('home') }}" class="inline-flex items-center space-x-3"><div class="w-12 h-12 bg-white/10 backdrop-blur-sm rounded-2xl flex items-center justify-center"><span class="text-2xl">🐟</span></div><span class="text-2xl font-bold text-white">Kelompok Usaha Bersama Bahari</span></a>
            <p class="mt-3 text-primary-200">Masuk ke akun Anda</p>
        </div>
        <div class="bg-white rounded-3xl shadow-2xl p-8">
            @if(session('status'))<div class="mb-6 bg-green-100 border border-green-200 text-green-700 px-4 py-3 rounded-lg text-sm">{{ session('status') }}</div>@endif
            <form method="POST" action="{{ route('login') }}" class="space-y-6">
                @csrf
                <div><label for="email" class="block text-sm font-medium text-gray-700 mb-2">Email</label><input id="email" name="email" type="email" required value="{{ old('email') }}" class="block w-full px-4 py-3 border border-gray-300 rounded-xl focus:ring-2 focus:ring-primary-500 focus:border-primary-500 @error('email') border-red-500 @enderror" placeholder="nama@email.com">@error('email')<p class="mt-2 text-sm text-red-600">{{ $message }}</p>@enderror</div>
                <div><label for="password" class="block text-sm font-medium text-gray-700 mb-2">Password</label><input id="password" name="password" type="password" required class="block w-full px-4 py-3 border border-gray-300 rounded-xl focus:ring-2 focus:ring-primary-500 focus:border-primary-500 @error('password') border-red-500 @enderror" placeholder="••••••••">@error('password')<p class="mt-2 text-sm text-red-600">{{ $message }}</p>@enderror</div>
                <div class="flex items-center justify-between"><label class="flex items-center"><input name="remember" type="checkbox" class="h-4 w-4 text-primary-600 rounded"><span class="ml-2 text-sm text-gray-700">Ingat saya</span></label><a href="{{ route('password.request') }}" class="text-sm font-medium text-primary-600 hover:text-primary-500">Lupa password?</a></div>
                <button type="submit" class="w-full bg-primary-600 hover:bg-primary-700 text-white font-semibold py-3 px-4 rounded-xl transition-colors">Masuk</button>
            </form>
            <div class="mt-6"><div class="relative"><div class="absolute inset-0 flex items-center"><div class="w-full border-t border-gray-200"></div></div><div class="relative flex justify-center text-sm"><span class="px-4 bg-white text-gray-500">Belum punya akun?</span></div></div><a href="{{ route('register') }}" class="mt-4 w-full inline-flex justify-center items-center py-3 px-4 border-2 border-primary-600 rounded-xl text-primary-600 font-semibold hover:bg-primary-50 transition-colors">Daftar Sekarang</a></div>
        </div>
        <div class="mt-6 text-center"><a href="{{ route('home') }}" class="text-primary-200 hover:text-white text-sm">← Kembali ke Beranda</a></div>
    </div>
</div>
@endsection
