<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\Product;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // Create Admin User
        User::create([
            'name' => 'Admin Kelompok Usaha Bersama Bahari',
            'email' => 'admin@kubbahari.com',
            'password' => Hash::make('password123'),
            'role' => 'admin',
            'phone' => '081234567890',
            'email_verified_at' => now(),
        ]);

        // Create Demo Customer
        User::create([
            'name' => 'Customer Demo',
            'email' => 'customer@example.com',
            'password' => Hash::make('password123'),
            'role' => 'customer',
            'phone' => '081234567891',
            'email_verified_at' => now(),
        ]);

        // Create Categories
        $categories = [
            ['name' => 'Teri Medan', 'slug' => 'teri-medan', 'description' => 'Teri premium dari Sumatera Utara dengan kualitas terbaik', 'is_active' => true],
            ['name' => 'Teri Nasi', 'slug' => 'teri-nasi', 'description' => 'Teri kecil cocok untuk campuran nasi dan lauk', 'is_active' => true],
            ['name' => 'Teri Jengki', 'slug' => 'teri-jengki', 'description' => 'Teri ukuran sedang dengan rasa gurih khas', 'is_active' => true],
            ['name' => 'Teri Kering', 'slug' => 'teri-kering', 'description' => 'Teri kering tahan lama untuk stok bulanan', 'is_active' => true],
            ['name' => 'Teri Asin', 'slug' => 'teri-asin', 'description' => 'Teri dengan kadar garam tinggi untuk masakan tradisional', 'is_active' => true],
        ];

        foreach ($categories as $category) {
            Category::create($category);
        }

        // Create Products
        $products = [
            ['category_id' => 1, 'name' => 'Teri Medan Super Premium', 'slug' => 'teri-medan-super-premium', 'short_description' => 'Teri medan pilihan kualitas super', 'description' => 'Teri medan berkualitas super premium, dipilih dari hasil tangkapan terbaik nelayan Sumatera Utara. Cocok untuk sambal teri, nasi goreng, dan berbagai masakan Indonesia.', 'price' => 85000, 'stock' => 100, 'weight' => 250, 'is_active' => true, 'is_featured' => true],
            ['category_id' => 1, 'name' => 'Teri Medan Grade A', 'slug' => 'teri-medan-grade-a', 'short_description' => 'Teri medan kualitas grade A', 'description' => 'Teri medan kualitas grade A dengan ukuran seragam dan rasa yang gurih. Ideal untuk berbagai olahan masakan.', 'price' => 65000, 'stock' => 150, 'weight' => 250, 'is_active' => true, 'is_featured' => false],
            ['category_id' => 2, 'name' => 'Teri Nasi Halus', 'slug' => 'teri-nasi-halus', 'short_description' => 'Teri nasi ukuran halus', 'description' => 'Teri nasi dengan ukuran halus, sempurna untuk taburan nasi hangat atau campuran sambal.', 'price' => 55000, 'stock' => 200, 'weight' => 200, 'is_active' => true, 'is_featured' => true],
            ['category_id' => 2, 'name' => 'Teri Nasi Premium', 'slug' => 'teri-nasi-premium', 'short_description' => 'Teri nasi kualitas premium', 'description' => 'Teri nasi premium dengan tekstur renyah dan rasa gurih yang khas.', 'price' => 70000, 'stock' => 120, 'weight' => 200, 'is_active' => true, 'is_featured' => false],
            ['category_id' => 3, 'name' => 'Teri Jengki Segar', 'slug' => 'teri-jengki-segar', 'short_description' => 'Teri jengki segar berkualitas', 'description' => 'Teri jengki segar dengan ukuran sedang, cocok untuk digoreng kering atau dijadikan sambal.', 'price' => 60000, 'stock' => 180, 'weight' => 250, 'is_active' => true, 'is_featured' => true],
            ['category_id' => 3, 'name' => 'Teri Jengki Jumbo', 'slug' => 'teri-jengki-jumbo', 'short_description' => 'Teri jengki ukuran jumbo', 'description' => 'Teri jengki ukuran jumbo pilihan dengan daging tebal dan gurih.', 'price' => 75000, 'stock' => 90, 'weight' => 250, 'is_active' => true, 'is_featured' => false],
            ['category_id' => 4, 'name' => 'Teri Kering Ekonomis', 'slug' => 'teri-kering-ekonomis', 'short_description' => 'Teri kering harga ekonomis', 'description' => 'Teri kering dengan harga ekonomis, cocok untuk kebutuhan sehari-hari.', 'price' => 45000, 'stock' => 250, 'weight' => 200, 'is_active' => true, 'is_featured' => false],
            ['category_id' => 4, 'name' => 'Teri Kering Premium', 'slug' => 'teri-kering-premium', 'short_description' => 'Teri kering kualitas premium', 'description' => 'Teri kering premium dengan proses pengeringan sempurna, tahan lama hingga 6 bulan.', 'price' => 80000, 'stock' => 100, 'weight' => 250, 'is_active' => true, 'is_featured' => true],
            ['category_id' => 5, 'name' => 'Teri Asin Tradisional', 'slug' => 'teri-asin-tradisional', 'short_description' => 'Teri asin resep tradisional', 'description' => 'Teri asin dengan resep tradisional nelayan, rasa asin gurih yang khas.', 'price' => 50000, 'stock' => 200, 'weight' => 200, 'is_active' => true, 'is_featured' => false],
            ['category_id' => 5, 'name' => 'Teri Asin Super', 'slug' => 'teri-asin-super', 'short_description' => 'Teri asin kualitas super', 'description' => 'Teri asin super dengan kadar garam pas dan kualitas terjamin.', 'price' => 65000, 'stock' => 150, 'weight' => 250, 'is_active' => true, 'is_featured' => false],
        ];

        foreach ($products as $product) {
            Product::create($product);
        }

        $this->command->info('Database seeded successfully!');
        $this->command->info('Admin: admin@kubbahari.com / password123');
        $this->command->info('Customer: customer@example.com / password123');
    }
}
