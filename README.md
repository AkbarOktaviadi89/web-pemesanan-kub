# E-Commerce Ikan Teri - KUB Bahari

Sistem E-Commerce untuk Kelompok Usaha Bersama (KUB) Bahari yang menjual ikan teri berkualitas premium. Dibangun dengan Laravel 10 dan terintegrasi dengan Xendit Payment Gateway.

## 🐟 Fitur Utama

### Frontend (Pelanggan)
- Halaman beranda dengan produk unggulan
- Katalog produk dengan filter dan pencarian
- Detail produk lengkap
- Keranjang belanja
- Checkout dengan integrasi Xendit
- Riwayat pesanan
- Profil pengguna

### Backend (Admin)
- Dashboard dengan statistik penjualan
- Manajemen produk (CRUD)
- Manajemen kategori (CRUD)
- Manajemen pesanan
- Laporan penjualan
- Daftar pelanggan

### Payment Gateway
- Integrasi Xendit
- Virtual Account (BCA, BNI, BRI, Mandiri)
- E-Wallet (OVO, Dana, ShopeePay)
- QRIS

## 🛠️ Teknologi

- **Backend**: Laravel 10.x
- **Frontend**: Blade Templates + Tailwind CSS + Alpine.js
- **Database**: MySQL 8.0+
- **Payment**: Xendit API

## 📦 Instalasi

1. **Clone & Install**
```bash
git clone https://github.com/your-repo/kub-bahari.git
cd kub-bahari
composer install
npm install
```

2. **Setup Environment**
```bash
cp .env.example .env
php artisan key:generate
```

3. **Konfigurasi Database & Xendit** di `.env`

4. **Migrasi Database**
```bash
php artisan migrate --seed
php artisan storage:link
```

5. **Build Assets & Run**
```bash
npm run build
php artisan serve
```

## 👤 Akun Default

| Role | Email | Password |
|------|-------|----------|
| Admin | admin@kubbahari.com | password123 |
| Customer | customer@example.com | password123 |

## 📁 Struktur Project

```
kub-bahari/
├── app/
│   ├── Http/Controllers/
│   │   ├── Admin/           # Admin controllers
│   │   ├── Auth/            # Authentication
│   │   ├── Customer/        # Customer controllers
│   │   └── Api/             # API controllers
│   ├── Models/              # Eloquent models
│   └── Services/            # Business logic
├── database/
│   ├── migrations/
│   └── seeders/
├── resources/views/
│   ├── admin/               # Admin views
│   ├── auth/                # Auth views
│   ├── customer/            # Customer views
│   ├── layouts/             # Layouts
│   └── partials/            # Partials
└── routes/web.php
```

## 📞 Kontak

KUB Bahari
- Email: cs@kubbahari.com
- WhatsApp: +62 812-3456-7890

## 📜 Lisensi

Copyright © 2024 KUB Bahari. All rights reserved.
