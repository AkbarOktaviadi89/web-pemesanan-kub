# 📘 Panduan Instalasi & Menjalankan Website E-Commerce KUB Bahari

## 📋 Persyaratan Sistem

Pastikan komputer Anda sudah terinstall:

| Software | Versi Minimum | Cek Versi |
|----------|---------------|-----------|
| PHP | 8.1+ | `php -v` |
| Composer | 2.0+ | `composer -V` |
| MySQL | 8.0+ | `mysql --version` |
| Node.js | 16+ | `node -v` |
| NPM | 8+ | `npm -v` |

### Instalasi Persyaratan (Windows)

1. **XAMPP** (sudah termasuk PHP & MySQL): https://www.apachefriends.org/
2. **Composer**: https://getcomposer.org/download/
3. **Node.js**: https://nodejs.org/

### Instalasi Persyaratan (Ubuntu/Linux)

```bash
# Update package
sudo apt update

# Install PHP 8.2 dan ekstensi yang diperlukan
sudo apt install php8.2 php8.2-cli php8.2-common php8.2-mysql php8.2-xml php8.2-curl php8.2-gd php8.2-mbstring php8.2-zip php8.2-bcmath

# Install Composer
curl -sS https://getcomposer.org/installer | php
sudo mv composer.phar /usr/local/bin/composer

# Install MySQL
sudo apt install mysql-server

# Install Node.js
curl -fsSL https://deb.nodesource.com/setup_18.x | sudo -E bash -
sudo apt install nodejs
```

---

## 🚀 Langkah-Langkah Instalasi

### Langkah 1: Extract File

Extract file `KUB-Bahari-E-Commerce-Complete.zip` ke folder yang diinginkan, misalnya:
- Windows: `C:\laragon\www\kub-bahari` atau `C:\xampp\htdocs\kub-bahari`
- Linux/Mac: `/var/www/kub-bahari` atau `~/projects/kub-bahari`

```bash
# Contoh di Linux
unzip KUB-Bahari-E-Commerce-Complete.zip -d ~/projects/
cd ~/projects/web
```

### Langkah 2: Install Dependencies PHP

Buka terminal/command prompt di folder `web`, lalu jalankan:

```bash
cd web
composer install
```

Tunggu hingga proses selesai (bisa memakan waktu 2-5 menit).

### Langkah 3: Setup File Environment

```bash
# Copy file .env.example menjadi .env
cp .env.example .env

# Generate application key
php artisan key:generate
```

### Langkah 4: Buat Database MySQL

#### Menggunakan Command Line:
```bash
# Login ke MySQL
mysql -u root -p

# Buat database baru
CREATE DATABASE kub_bahari;
EXIT;
```

#### Menggunakan phpMyAdmin:
1. Buka `http://localhost/phpmyadmin`
2. Klik "New" di sidebar kiri
3. Masukkan nama database: `kub_bahari`
4. Klik "Create"

### Langkah 5: Konfigurasi Database

Edit file `.env` dengan text editor (Notepad++, VS Code, dll):

```env
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=kub_bahari
DB_USERNAME=root
DB_PASSWORD=            # Kosongkan jika tidak ada password (XAMPP default)
```

### Langkah 6: Jalankan Migrasi Database

```bash
# Buat tabel-tabel database
php artisan migrate

# Isi data sample (kategori, produk, user admin)
php artisan db:seed
```

Jika berhasil, akan muncul pesan:
```
Database seeded successfully!
Admin: admin@kubbahari.com / password123
Customer: customer@example.com / password123
```

### Langkah 7: Buat Storage Link

```bash
php artisan storage:link
```

### Langkah 8: Jalankan Server Development

```bash
php artisan serve
```

Output:
```
Starting Laravel development server: http://127.0.0.1:8000
```

### Langkah 9: Buka Website

Buka browser dan akses:
- **Website**: http://127.0.0.1:8000 atau http://localhost:8000
- **Admin Panel**: http://localhost:8000/admin/dashboard (login dulu)

---

## 👤 Akun Default

| Role | Email | Password |
|------|-------|----------|
| Admin | admin@kubbahari.com | password123 |
| Customer | customer@example.com | password123 |

---

## ⚙️ Konfigurasi Xendit (Payment Gateway)

Untuk mengaktifkan pembayaran online:

1. Daftar akun di https://dashboard.xendit.co/register
2. Dapatkan API Keys di menu Settings > API Keys
3. Edit file `.env`:

```env
XENDIT_SECRET_KEY=xnd_development_xxxxxxxx
XENDIT_PUBLIC_KEY=xnd_public_development_xxxxxxxx
XENDIT_CALLBACK_TOKEN=your_callback_token
```

4. Set Callback URL di Dashboard Xendit:
   - URL: `https://yourdomain.com/api/xendit/callback`
   - (Untuk testing lokal, gunakan ngrok)

---

## 🔧 Perintah Artisan Berguna

```bash
# Menjalankan server
php artisan serve

# Menjalankan di port tertentu
php artisan serve --port=8080

# Clear cache
php artisan cache:clear
php artisan config:clear
php artisan view:clear

# Reset database (hapus semua data & migrate ulang)
php artisan migrate:fresh --seed

# Melihat daftar routes
php artisan route:list
```

---

## 📁 Struktur Folder Penting

```
web/
├── app/
│   ├── Http/Controllers/     # Logic aplikasi
│   ├── Models/               # Model database
│   └── Services/             # Service (Xendit, dll)
├── config/                   # File konfigurasi
├── database/
│   ├── migrations/           # Struktur tabel
│   └── seeders/              # Data sample
├── public/                   # File publik (css, js, images)
├── resources/views/          # Template Blade
├── routes/web.php            # Definisi URL
├── storage/                  # Upload files, logs
└── .env                      # Konfigurasi environment
```

---

## ❓ Troubleshooting

### Error: "Could not find driver"
```bash
# Install ekstensi MySQL untuk PHP
sudo apt install php8.2-mysql   # Linux
# atau aktifkan extension=pdo_mysql di php.ini (Windows)
```

### Error: "Permission denied" (Linux)
```bash
sudo chmod -R 775 storage bootstrap/cache
sudo chown -R www-data:www-data storage bootstrap/cache
```

### Error: "Class not found"
```bash
composer dump-autoload
php artisan config:clear
```

### Error: "SQLSTATE connection refused"
- Pastikan MySQL sudah berjalan
- Cek username dan password di `.env`

### Halaman Blank / Error 500
```bash
# Cek log error
cat storage/logs/laravel.log

# Clear semua cache
php artisan optimize:clear
```

---

## 🌐 Deploy ke Hosting

### Shared Hosting (cPanel):

1. Upload semua file ke `public_html`
2. Pindahkan isi folder `public/` ke `public_html/`
3. Edit `public_html/index.php`:
   ```php
   require __DIR__.'/../vendor/autoload.php';
   $app = require_once __DIR__.'/../bootstrap/app.php';
   ```
   Menjadi:
   ```php
   require __DIR__.'/vendor/autoload.php';
   $app = require_once __DIR__.'/bootstrap/app.php';
   ```
4. Import database via phpMyAdmin
5. Sesuaikan `.env` dengan kredensial hosting

### VPS (Ubuntu + Nginx):

```bash
# Install Nginx
sudo apt install nginx

# Konfigurasi virtual host
sudo nano /etc/nginx/sites-available/kubbahari

# Isi dengan:
server {
    listen 80;
    server_name yourdomain.com;
    root /var/www/kub-bahari/public;

    index index.php;

    location / {
        try_files $uri $uri/ /index.php?$query_string;
    }

    location ~ \.php$ {
        fastcgi_pass unix:/var/run/php/php8.2-fpm.sock;
        fastcgi_param SCRIPT_FILENAME $realpath_root$fastcgi_script_name;
        include fastcgi_params;
    }
}

# Aktifkan site
sudo ln -s /etc/nginx/sites-available/kubbahari /etc/nginx/sites-enabled/
sudo nginx -t
sudo systemctl restart nginx
```

---

## 📞 Butuh Bantuan?

Jika mengalami kendala, silakan:
1. Baca pesan error dengan teliti
2. Cek file `storage/logs/laravel.log`
3. Google pesan error yang muncul
4. Tanyakan di forum Laravel Indonesia

---

**Selamat! Website E-Commerce KUB Bahari siap digunakan! 🎉**
