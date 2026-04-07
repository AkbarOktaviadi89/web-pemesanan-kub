<nav x-data="{
    mobileMenu: false,
    cartCount: 0,
    init() {
        this.cartCount = window.__cartCount || 0;
        window.addEventListener('cart-count', (e) => {
            if (typeof e.detail?.count === 'number') this.cartCount = e.detail.count;
        });
    }
}" x-init="init()" class="bg-white shadow-sm sticky top-0 z-50">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex justify-between items-center h-16">
            <div class="flex items-center space-x-8">
                <a href="{{ route('home') }}" class="flex items-center space-x-2">
                    <span class="text-2xl">🐟</span>
                    <span class="text-xl font-bold text-primary-700">Kelompok Usaha Bersama Bahari</span>
                </a>
                <div class="hidden md:flex items-center space-x-6">
                    <a href="{{ route('products.index') }}" class="text-gray-700 hover:text-primary-600 font-medium {{ request()->routeIs('products.*') ? 'text-primary-600' : '' }}">Produk</a>
                    <a href="{{ route('about') }}" class="text-gray-700 hover:text-primary-600 font-medium {{ request()->routeIs('about') ? 'text-primary-600' : '' }}">Tentang Kami</a>
                    <a href="{{ route('contact') }}" class="text-gray-700 hover:text-primary-600 font-medium {{ request()->routeIs('contact') ? 'text-primary-600' : '' }}">Kontak</a>
                </div>
            </div>
            <div class="flex items-center space-x-4">
                @auth
                <a href="{{ route('cart.index') }}" class="text-gray-500 hover:text-primary-600 relative">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 3h2l.4 2M7 13h10l4-8H5.4M7 13L5.4 5M7 13l-2.293 2.293c-.63.63-.184 1.707.707 1.707H17m0 0a2 2 0 100 4 2 2 0 000-4zm-8 2a2 2 0 11-4 0 2 2 0 014 0z"></path></svg>
                    <span x-show="cartCount > 0" x-cloak class="absolute -top-2 -right-2 min-w-5 h-5 px-1 rounded-full bg-red-500 text-white text-[11px] font-bold flex items-center justify-center" x-text="cartCount"></span>
                </a>
                <div x-data="{ open: false }" class="relative">
                    <button @click="open = !open" class="flex items-center space-x-2 text-gray-700 hover:text-primary-600">
                        <div class="w-8 h-8 bg-primary-100 rounded-full flex items-center justify-center">
                            <span class="text-primary-700 font-semibold text-sm">{{ substr(auth()->user()->name, 0, 1) }}</span>
                        </div>
                        <span class="hidden sm:inline font-medium">{{ auth()->user()->name }}</span>
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"></path></svg>
                    </button>
                    <div x-show="open" @click.away="open = false" x-cloak class="absolute right-0 mt-2 w-48 bg-white rounded-xl shadow-lg py-2 border">
                        @if(auth()->user()->role === 'admin')
                        <a href="{{ route('admin.dashboard') }}" class="block px-4 py-2 text-gray-700 hover:bg-primary-50">Dashboard Admin</a>
                        @endif
                        <a href="{{ route('customer.orders') }}" class="block px-4 py-2 text-gray-700 hover:bg-primary-50">Pesanan Saya</a>
                        <a href="{{ route('customer.profile.edit') }}" class="block px-4 py-2 text-gray-700 hover:bg-primary-50">Profil Saya</a>
                        <hr class="my-2">
                        <form method="POST" action="{{ route('logout') }}">
                            @csrf
                            <button type="submit" class="w-full text-left px-4 py-2 text-gray-700 hover:bg-red-50 hover:text-red-600">Keluar</button>
                        </form>
                    </div>
                </div>
                @else
                <div class="hidden sm:flex items-center space-x-3">
                    <a href="{{ route('login') }}" class="text-gray-700 hover:text-primary-600 font-medium">Masuk</a>
                    <a href="{{ route('register') }}" class="bg-primary-600 hover:bg-primary-700 text-white px-4 py-2 rounded-lg font-medium">Daftar</a>
                </div>
                <a href="{{ route('login') }}" class="sm:hidden text-gray-700 hover:text-primary-600 font-medium">Masuk</a>
                @endauth
                <button @click="mobileMenu = !mobileMenu" class="md:hidden text-gray-500">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"></path></svg>
                </button>
            </div>
        </div>
    </div>
    <!-- Mobile Menu -->
    <div x-show="mobileMenu" x-cloak class="md:hidden bg-white border-t px-4 py-3 space-y-2">
        <a href="{{ route('products.index') }}" class="block py-2 text-gray-700">Produk</a>
        <a href="{{ route('about') }}" class="block py-2 text-gray-700">Tentang Kami</a>
        <a href="{{ route('contact') }}" class="block py-2 text-gray-700">Kontak</a>
        @auth
        <hr class="my-2">
        <a href="{{ route('cart.index') }}" class="block py-2 text-gray-700">Keranjang</a>
        <a href="{{ route('customer.orders') }}" class="block py-2 text-gray-700">Pesanan Saya</a>
        <a href="{{ route('customer.profile.edit') }}" class="block py-2 text-gray-700">Profil</a>
        @endauth
    </div>
</nav>
