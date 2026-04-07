<footer class="bg-primary-700 text-white">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-12">
        <div class="grid grid-cols-1 md:grid-cols-4 gap-8">
            <div>
                <div class="flex items-center space-x-3 mb-4"><span class="text-2xl">🐟</span><span class="text-xl font-bold">Kelompok Usaha Bersama Bahari</span></div>
                <p class="text-primary-200 text-sm">Kelompok Usaha Bersama Bahari menyediakan ikan teri berkualitas premium langsung dari nelayan tradisional.</p>
            </div>
            <div>
                <h3 class="font-semibold text-lg mb-4">Tautan Cepat</h3>
                <ul class="space-y-2 text-sm">
                    <li><a href="{{ route('home') }}" class="text-primary-200 hover:text-white">Beranda</a></li>
                    <li><a href="{{ route('products.index') }}" class="text-primary-200 hover:text-white">Produk</a></li>
                    <li><a href="{{ route('about') }}" class="text-primary-200 hover:text-white">Tentang Kami</a></li>
                    <li><a href="{{ route('contact') }}" class="text-primary-200 hover:text-white">Kontak</a></li>
                </ul>
            </div>
            <div>
                <h3 class="font-semibold text-lg mb-4">Kategori</h3>
                <ul class="space-y-2 text-sm">
                    <li><a href="#" class="text-primary-200 hover:text-white">Teri Medan</a></li>
                    <li><a href="#" class="text-primary-200 hover:text-white">Teri Nasi</a></li>
                    <li><a href="#" class="text-primary-200 hover:text-white">Teri Jengki</a></li>
                    <li><a href="#" class="text-primary-200 hover:text-white">Teri Kering</a></li>
                </ul>
            </div>
            <div>
                <h3 class="font-semibold text-lg mb-4">Kontak</h3>
                <ul class="space-y-3 text-sm">
                    <li class="flex items-start space-x-3"><svg class="w-5 h-5 text-primary-300 mt-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"></path></svg><span class="text-primary-200">Pulau Pasaran, Kota Karang, Teluk Betung Timur, Bandar Lampung, Lampung, Indonesia</span></li>
                    <li class="flex items-center space-x-3"><svg class="w-5 h-5 text-primary-300" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z"></path></svg><span class="text-primary-200">+62 812-3456-7890</span></li>
                    <li class="flex items-center space-x-3"><svg class="w-5 h-5 text-primary-300" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"></path></svg><span class="text-primary-200">cs@kubbahari.com</span></li>
                </ul>
            </div>
        </div>
    </div>
    <div class="border-t border-primary-600">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-4 flex flex-col md:flex-row justify-between items-center">
            <p class="text-primary-300 text-sm">&copy; {{ date('Y') }} Kelompok Usaha Bersama Bahari. Hak Cipta Dilindungi.</p>
            <div class="flex items-center space-x-4 mt-2 md:mt-0">
                <span class="text-primary-300 text-sm">Pembayaran Aman:</span>
                <div class="flex items-center space-x-2 text-xs">
                    <span class="bg-white/10 px-2 py-1 rounded">BCA</span>
                    <span class="bg-white/10 px-2 py-1 rounded">BNI</span>
                    <span class="bg-white/10 px-2 py-1 rounded">QRIS</span>
                </div>
            </div>
        </div>
    </div>
</footer>
