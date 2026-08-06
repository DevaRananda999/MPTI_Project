<?php

declare(strict_types=1);

namespace App\Console\Commands;

use App\Services\FirebaseService;
use Illuminate\Console\Command;

class FirebaseSeeder extends Command
{
    protected $signature = 'firebase:seed';
    protected $description = 'Seed Firebase Realtime Database with initial data';

    protected FirebaseService $firebase;

    public function __construct(FirebaseService $firebase)
    {
        parent::__construct();
        $this->firebase = $firebase;
    }

    public function handle(): int
    {
        $this->info('🔥 Seeding Firebase Realtime Database...');

        // 1. Seed Kategori
        $this->info('📁 Seeding Kategori...');
        $categories = [
            'Beras & Tepung', 'Minyak Goreng', 'Gula & Garam', 'Mie Instan',
            'Susu & Kopi', 'Sabun & Detergen', 'Bumbu Dapur', 'Minuman',
            'Makanan Ringan', 'Kebutuhan Rumah Tangga',
        ];

        foreach ($categories as $cat) {
            $this->firebase->insert('categories', [
                'nama' => $cat,
                'created_at' => now()->toIso8601String(),
            ]);
        }
        $this->info("  ✅ {$this->count(count($categories))} kategori");

        // 2. Seed Produk
        $this->info('📦 Seeding Produk...');
        $products = [
            // Beras & Tepung
            ['nama' => 'Beras Pandan Wangi Premium 5kg', 'kategori' => 'Beras & Tepung', 'harga_beli' => 60000, 'harga_jual' => 70000, 'stok' => 50, 'satuan' => 'karung'],
            ['nama' => 'Beras Rojolele Medium 5kg', 'kategori' => 'Beras & Tepung', 'harga_beli' => 50000, 'harga_jual' => 60000, 'stok' => 45, 'satuan' => 'karung'],
            ['nama' => 'Beras IR64 Pera 5kg', 'kategori' => 'Beras & Tepung', 'harga_beli' => 48000, 'harga_jual' => 55000, 'stok' => 60, 'satuan' => 'karung'],
            ['nama' => 'Beras Ketan Hitam 1kg', 'kategori' => 'Beras & Tepung', 'harga_beli' => 22000, 'harga_jual' => 26000, 'stok' => 30, 'satuan' => 'pcs'],
            ['nama' => 'Beras Ketan Putih 1kg', 'kategori' => 'Beras & Tepung', 'harga_beli' => 18000, 'harga_jual' => 22000, 'stok' => 40, 'satuan' => 'pcs'],
            ['nama' => 'Tepung Terigu Segitiga Biru 1kg', 'kategori' => 'Beras & Tepung', 'harga_beli' => 11000, 'harga_jual' => 14000, 'stok' => 100, 'satuan' => 'pcs'],
            ['nama' => 'Tepung Terigu Kunci Biru 1kg', 'kategori' => 'Beras & Tepung', 'harga_beli' => 12000, 'harga_jual' => 15000, 'stok' => 80, 'satuan' => 'pcs'],
            ['nama' => 'Tepung Terigu Cakra Kembar 1kg', 'kategori' => 'Beras & Tepung', 'harga_beli' => 13000, 'harga_jual' => 16500, 'stok' => 75, 'satuan' => 'pcs'],
            ['nama' => 'Tepung Beras Rose Brand 500g', 'kategori' => 'Beras & Tepung', 'harga_beli' => 6500, 'harga_jual' => 8500, 'stok' => 120, 'satuan' => 'pcs'],
            ['nama' => 'Tepung Ketan Rose Brand 500g', 'kategori' => 'Beras & Tepung', 'harga_beli' => 8000, 'harga_jual' => 10500, 'stok' => 90, 'satuan' => 'pcs'],
            ['nama' => 'Tepung Tapioka Pak Tani 500g', 'kategori' => 'Beras & Tepung', 'harga_beli' => 6000, 'harga_jual' => 8000, 'stok' => 85, 'satuan' => 'pcs'],
            ['nama' => 'Tepung Maizena Maizenaku 150g', 'kategori' => 'Beras & Tepung', 'harga_beli' => 4500, 'harga_jual' => 6000, 'stok' => 60, 'satuan' => 'kotak'],

            // Minyak Goreng
            ['nama' => 'Minyak Goreng Bimoli Klasik 2L', 'kategori' => 'Minyak Goreng', 'harga_beli' => 33000, 'harga_jual' => 38000, 'stok' => 50, 'satuan' => 'pouch'],
            ['nama' => 'Minyak Goreng Bimoli Klasik 1L', 'kategori' => 'Minyak Goreng', 'harga_beli' => 17000, 'harga_jual' => 20000, 'stok' => 70, 'satuan' => 'pouch'],
            ['nama' => 'Minyak Goreng SunCo 2L', 'kategori' => 'Minyak Goreng', 'harga_beli' => 34000, 'harga_jual' => 39500, 'stok' => 45, 'satuan' => 'pouch'],
            ['nama' => 'Minyak Goreng Tropical 2L', 'kategori' => 'Minyak Goreng', 'harga_beli' => 33500, 'harga_jual' => 38500, 'stok' => 60, 'satuan' => 'pouch'],
            ['nama' => 'Minyak Goreng Sania 2L', 'kategori' => 'Minyak Goreng', 'harga_beli' => 32000, 'harga_jual' => 37000, 'stok' => 55, 'satuan' => 'pouch'],
            ['nama' => 'Minyak Goreng Filma 2L', 'kategori' => 'Minyak Goreng', 'harga_beli' => 33000, 'harga_jual' => 38000, 'stok' => 40, 'satuan' => 'pouch'],
            ['nama' => 'Minyak Goreng Fortune 1L', 'kategori' => 'Minyak Goreng', 'harga_beli' => 15500, 'harga_jual' => 18500, 'stok' => 80, 'satuan' => 'pouch'],
            ['nama' => 'Minyak Goreng Curah (Per Kg)', 'kategori' => 'Minyak Goreng', 'harga_beli' => 13000, 'harga_jual' => 15500, 'stok' => 150, 'satuan' => 'kg'],
            ['nama' => 'Mentega Blue Band Serbaguna 200g', 'kategori' => 'Minyak Goreng', 'harga_beli' => 8000, 'harga_jual' => 10500, 'stok' => 100, 'satuan' => 'sachet'],

            // Gula & Garam
            ['nama' => 'Gula Pasir Gulaku Premium 1kg', 'kategori' => 'Gula & Garam', 'harga_beli' => 15000, 'harga_jual' => 17500, 'stok' => 100, 'satuan' => 'pcs'],
            ['nama' => 'Gula Pasir Gulaku Tebu 1kg', 'kategori' => 'Gula & Garam', 'harga_beli' => 14500, 'harga_jual' => 17000, 'stok' => 120, 'satuan' => 'pcs'],
            ['nama' => 'Gula Pasir Rose Brand 1kg', 'kategori' => 'Gula & Garam', 'harga_beli' => 14000, 'harga_jual' => 16500, 'stok' => 90, 'satuan' => 'pcs'],
            ['nama' => 'Gula Merah Aren Asli (Per Kg)', 'kategori' => 'Gula & Garam', 'harga_beli' => 20000, 'harga_jual' => 25000, 'stok' => 30, 'satuan' => 'kg'],
            ['nama' => 'Gula Merah Kelapa (Per Kg)', 'kategori' => 'Gula & Garam', 'harga_beli' => 16000, 'harga_jual' => 20000, 'stok' => 40, 'satuan' => 'kg'],
            ['nama' => 'Garam Halus Cap Kapal 250g', 'kategori' => 'Gula & Garam', 'harga_beli' => 2000, 'harga_jual' => 3500, 'stok' => 150, 'satuan' => 'pcs'],
            ['nama' => 'Garam Halus Dolphin 250g', 'kategori' => 'Gula & Garam', 'harga_beli' => 2500, 'harga_jual' => 4000, 'stok' => 100, 'satuan' => 'pcs'],
            ['nama' => 'Garam Kasar (Garam Krosok) 500g', 'kategori' => 'Gula & Garam', 'harga_beli' => 3000, 'harga_jual' => 5000, 'stok' => 80, 'satuan' => 'bungkus'],

            // Telur & Lauk Pauk
            ['nama' => 'Telur Ayam Negeri (Per Kg)', 'kategori' => 'Lauk Pauk', 'harga_beli' => 26000, 'harga_jual' => 29000, 'stok' => 100, 'satuan' => 'kg'],
            ['nama' => 'Telur Ayam Kampung (Per Butir)', 'kategori' => 'Lauk Pauk', 'harga_beli' => 2500, 'harga_jual' => 3500, 'stok' => 150, 'satuan' => 'butir'],
            ['nama' => 'Telur Puyuh (Per Kg)', 'kategori' => 'Lauk Pauk', 'harga_beli' => 30000, 'harga_jual' => 35000, 'stok' => 20, 'satuan' => 'kg'],
            ['nama' => 'Telur Asin Matang (Per Butir)', 'kategori' => 'Lauk Pauk', 'harga_beli' => 3500, 'harga_jual' => 4500, 'stok' => 50, 'satuan' => 'butir'],
            ['nama' => 'Mie Instan Indomie Goreng Spesial', 'kategori' => 'Mie Instan', 'harga_beli' => 2800, 'harga_jual' => 3500, 'stok' => 300, 'satuan' => 'bungkus'],
            ['nama' => 'Mie Instan Indomie Soto Mie', 'kategori' => 'Mie Instan', 'harga_beli' => 2700, 'harga_jual' => 3500, 'stok' => 250, 'satuan' => 'bungkus'],
            ['nama' => 'Mie Instan Indomie Ayam Bawang', 'kategori' => 'Mie Instan', 'harga_beli' => 2700, 'harga_jual' => 3500, 'stok' => 250, 'satuan' => 'bungkus'],
            ['nama' => 'Mie Instan Indomie Kari Ayam', 'kategori' => 'Mie Instan', 'harga_beli' => 2800, 'harga_jual' => 3500, 'stok' => 200, 'satuan' => 'bungkus'],
            ['nama' => 'Mie Sedaap Goreng', 'kategori' => 'Mie Instan', 'harga_beli' => 2700, 'harga_jual' => 3500, 'stok' => 200, 'satuan' => 'bungkus'],
            ['nama' => 'Mie Sedaap Soto', 'kategori' => 'Mie Instan', 'harga_beli' => 2600, 'harga_jual' => 3500, 'stok' => 180, 'satuan' => 'bungkus'],
            ['nama' => 'Sarimi Isi 2 Goreng', 'kategori' => 'Mie Instan', 'harga_beli' => 3800, 'harga_jual' => 4500, 'stok' => 150, 'satuan' => 'bungkus'],
            ['nama' => 'Supermi Nutrimi Rasa Steak Ayam', 'kategori' => 'Mie Instan', 'harga_beli' => 3500, 'harga_jual' => 4500, 'stok' => 50, 'satuan' => 'bungkus'],
            ['nama' => 'Bihun Jagung Padamu 320g', 'kategori' => 'Mie Instan', 'harga_beli' => 6000, 'harga_jual' => 8000, 'stok' => 60, 'satuan' => 'bungkus'],
            ['nama' => 'Soun Naga 100g', 'kategori' => 'Mie Instan', 'harga_beli' => 2500, 'harga_jual' => 3500, 'stok' => 80, 'satuan' => 'bungkus'],
            ['nama' => 'Ikan Sarden ABC Tomat 155g', 'kategori' => 'Lauk Pauk', 'harga_beli' => 9000, 'harga_jual' => 11500, 'stok' => 60, 'satuan' => 'kaleng'],
            ['nama' => 'Ikan Sarden ABC Ekstra Pedas 425g', 'kategori' => 'Lauk Pauk', 'harga_beli' => 21000, 'harga_jual' => 25000, 'stok' => 40, 'satuan' => 'kaleng'],
            ['nama' => 'Kornet Sapi Prona 198g', 'kategori' => 'Lauk Pauk', 'harga_beli' => 22000, 'harga_jual' => 27000, 'stok' => 30, 'satuan' => 'kaleng'],

            // Susu & Minuman
            ['nama' => 'Susu Kental Manis Frisian Flag Coklat Pouch 280g', 'kategori' => 'Susu & Kopi', 'harga_beli' => 9500, 'harga_jual' => 12000, 'stok' => 80, 'satuan' => 'pouch'],
            ['nama' => 'Susu Kental Manis Frisian Flag Putih Pouch 280g', 'kategori' => 'Susu & Kopi', 'harga_beli' => 9500, 'harga_jual' => 12000, 'stok' => 85, 'satuan' => 'pouch'],
            ['nama' => 'Susu Kental Manis Indomilk Coklat Kaleng 370g', 'kategori' => 'Susu & Kopi', 'harga_beli' => 11000, 'harga_jual' => 14000, 'stok' => 60, 'satuan' => 'kaleng'],
            ['nama' => 'Susu Dancow Fortigro Instant 400g', 'kategori' => 'Susu & Kopi', 'harga_beli' => 45000, 'harga_jual' => 52000, 'stok' => 30, 'satuan' => 'box'],
            ['nama' => 'Susu Beruang Bear Brand 189ml', 'kategori' => 'Susu & Kopi', 'harga_beli' => 9500, 'harga_jual' => 11500, 'stok' => 100, 'satuan' => 'kaleng'],
            ['nama' => 'Susu UHT Ultra Milk Coklat 1000ml', 'kategori' => 'Minuman', 'harga_beli' => 18000, 'harga_jual' => 21000, 'stok' => 50, 'satuan' => 'kotak'],
            ['nama' => 'Susu UHT Ultra Milk Full Cream 1000ml', 'kategori' => 'Minuman', 'harga_beli' => 18000, 'harga_jual' => 21000, 'stok' => 45, 'satuan' => 'kotak'],
            ['nama' => 'Susu UHT Milo Active Go 180ml', 'kategori' => 'Minuman', 'harga_beli' => 4500, 'harga_jual' => 6000, 'stok' => 120, 'satuan' => 'kotak'],
            ['nama' => 'Kopi Kapal Api Special Mix 25g (Renceng)', 'kategori' => 'Susu & Kopi', 'harga_beli' => 12000, 'harga_jual' => 15000, 'stok' => 50, 'satuan' => 'renceng'],
            ['nama' => 'Kopi Luwak White Koffie (Renceng)', 'kategori' => 'Susu & Kopi', 'harga_beli' => 13500, 'harga_jual' => 16500, 'stok' => 45, 'satuan' => 'renceng'],
            ['nama' => 'Kopi Nescafe Classic 100g', 'kategori' => 'Susu & Kopi', 'harga_beli' => 35000, 'harga_jual' => 42000, 'stok' => 20, 'satuan' => 'botol'],
            ['nama' => 'Kopi Good Day Mocacinno (Renceng)', 'kategori' => 'Susu & Kopi', 'harga_beli' => 13000, 'harga_jual' => 16000, 'stok' => 40, 'satuan' => 'renceng'],
            ['nama' => 'Teh Sariwangi Isi 25 Teh Celup', 'kategori' => 'Minuman', 'harga_beli' => 6500, 'harga_jual' => 8500, 'stok' => 90, 'satuan' => 'kotak'],
            ['nama' => 'Teh Gopek Serbuk 40g', 'kategori' => 'Minuman', 'harga_beli' => 3500, 'harga_jual' => 5000, 'stok' => 70, 'satuan' => 'bungkus'],
            ['nama' => 'Sirup Marjan Boudoin Cocopandan 460ml', 'kategori' => 'Minuman', 'harga_beli' => 21000, 'harga_jual' => 26000, 'stok' => 40, 'satuan' => 'botol'],
            ['nama' => 'Sirup ABC Squash Delight Jeruk Florida 460ml', 'kategori' => 'Minuman', 'harga_beli' => 14000, 'harga_jual' => 18000, 'stok' => 50, 'satuan' => 'botol'],
            ['nama' => 'Aqua Botol 600ml', 'kategori' => 'Minuman', 'harga_beli' => 3000, 'harga_jual' => 4000, 'stok' => 120, 'satuan' => 'botol'],
            ['nama' => 'Aqua Galon (Isi Ulang)', 'kategori' => 'Minuman', 'harga_beli' => 18000, 'harga_jual' => 22000, 'stok' => 30, 'satuan' => 'galon'],
            ['nama' => 'Teh Pucuk Harum 350ml', 'kategori' => 'Minuman', 'harga_beli' => 3200, 'harga_jual' => 4500, 'stok' => 100, 'satuan' => 'botol'],

            // Bumbu Dapur
            ['nama' => 'Kecap Manis Bango 520ml Pouch', 'kategori' => 'Bumbu Dapur', 'harga_beli' => 22000, 'harga_jual' => 26500, 'stok' => 60, 'satuan' => 'pouch'],
            ['nama' => 'Kecap Manis ABC 520ml Pouch', 'kategori' => 'Bumbu Dapur', 'harga_beli' => 19000, 'harga_jual' => 23500, 'stok' => 65, 'satuan' => 'pouch'],
            ['nama' => 'Saos Sambal ABC Extra Pedas 340ml', 'kategori' => 'Bumbu Dapur', 'harga_beli' => 14000, 'harga_jual' => 17500, 'stok' => 40, 'satuan' => 'botol'],
            ['nama' => 'Saos Tomat Indofood 340ml', 'kategori' => 'Bumbu Dapur', 'harga_beli' => 11000, 'harga_jual' => 14000, 'stok' => 35, 'satuan' => 'botol'],
            ['nama' => 'Saos Tiram Saori 133ml', 'kategori' => 'Bumbu Dapur', 'harga_beli' => 10500, 'harga_jual' => 13000, 'stok' => 50, 'satuan' => 'botol'],
            ['nama' => 'Royco Kaldu Sapi 230g', 'kategori' => 'Bumbu Dapur', 'harga_beli' => 9000, 'harga_jual' => 11500, 'stok' => 70, 'satuan' => 'bungkus'],
            ['nama' => 'Royco Kaldu Ayam 230g', 'kategori' => 'Bumbu Dapur', 'harga_beli' => 9000, 'harga_jual' => 11500, 'stok' => 75, 'satuan' => 'bungkus'],
            ['nama' => 'Masako Rasa Sapi 250g', 'kategori' => 'Bumbu Dapur', 'harga_beli' => 8500, 'harga_jual' => 11000, 'stok' => 60, 'satuan' => 'bungkus'],
            ['nama' => 'Sasa Penyedap Rasa (MSG) 250g', 'kategori' => 'Bumbu Dapur', 'harga_beli' => 12000, 'harga_jual' => 15000, 'stok' => 50, 'satuan' => 'bungkus'],
            ['nama' => 'Lada Putih Bubuk Ladaku 30g', 'kategori' => 'Bumbu Dapur', 'harga_beli' => 6000, 'harga_jual' => 8000, 'stok' => 90, 'satuan' => 'sachet'],
            ['nama' => 'Ketumbar Bubuk Desaku 15g', 'kategori' => 'Bumbu Dapur', 'harga_beli' => 2000, 'harga_jual' => 3000, 'stok' => 100, 'satuan' => 'sachet'],
            ['nama' => 'Kunyit Bubuk Desaku 15g', 'kategori' => 'Bumbu Dapur', 'harga_beli' => 2000, 'harga_jual' => 3000, 'stok' => 95, 'satuan' => 'sachet'],
            ['nama' => 'Bumbu Racik Indofood Nasi Goreng', 'kategori' => 'Bumbu Dapur', 'harga_beli' => 1800, 'harga_jual' => 2500, 'stok' => 120, 'satuan' => 'sachet'],
            ['nama' => 'Bumbu Racik Indofood Sayur Asem', 'kategori' => 'Bumbu Dapur', 'harga_beli' => 1800, 'harga_jual' => 2500, 'stok' => 80, 'satuan' => 'sachet'],
            ['nama' => 'Santan Kara Kemasan Segitiga 65ml', 'kategori' => 'Bumbu Dapur', 'harga_beli' => 3000, 'harga_jual' => 4500, 'stok' => 150, 'satuan' => 'bungkus'],
            ['nama' => 'Terasi ABC Sachet (Isi 20)', 'kategori' => 'Bumbu Dapur', 'harga_beli' => 7000, 'harga_jual' => 9500, 'stok' => 40, 'satuan' => 'pack'],

            // Sabun & Detergen
            ['nama' => 'Detergen Bubuk Rinso Anti Noda 770g', 'kategori' => 'Sabun & Detergen', 'harga_beli' => 21000, 'harga_jual' => 25500, 'stok' => 50, 'satuan' => 'bungkus'],
            ['nama' => 'Detergen Bubuk Daia Putih 850g', 'kategori' => 'Sabun & Detergen', 'harga_beli' => 17000, 'harga_jual' => 21000, 'stok' => 60, 'satuan' => 'bungkus'],
            ['nama' => 'Detergen Bubuk Soklin Softergent 770g', 'kategori' => 'Sabun & Detergen', 'harga_beli' => 19000, 'harga_jual' => 23000, 'stok' => 55, 'satuan' => 'bungkus'],
            ['nama' => 'Detergen Cair Rinso Molto 750ml Pouch', 'kategori' => 'Sabun & Detergen', 'harga_beli' => 23000, 'harga_jual' => 28000, 'stok' => 40, 'satuan' => 'pouch'],
            ['nama' => 'Sabun Cuci Piring Sunlight Jeruk Nipis 650ml', 'kategori' => 'Sabun & Detergen', 'harga_beli' => 14000, 'harga_jual' => 17500, 'stok' => 80, 'satuan' => 'pouch'],
            ['nama' => 'Sabun Cuci Piring Mama Lemon 680ml', 'kategori' => 'Sabun & Detergen', 'harga_beli' => 12500, 'harga_jual' => 16000, 'stok' => 70, 'satuan' => 'pouch'],
            ['nama' => 'Sabun Cuci Piring Ekonomi Krim Sabun 400g', 'kategori' => 'Sabun & Detergen', 'harga_beli' => 4500, 'harga_jual' => 6500, 'stok' => 90, 'satuan' => 'cup'],
            ['nama' => 'Pewangi Pakaian Molto Floral Bliss 800ml', 'kategori' => 'Sabun & Detergen', 'harga_beli' => 24000, 'harga_jual' => 29000, 'stok' => 45, 'satuan' => 'pouch'],
            ['nama' => 'Pewangi Pakaian Downy Sunrise Fresh 700ml', 'kategori' => 'Sabun & Detergen', 'harga_beli' => 27000, 'harga_jual' => 33000, 'stok' => 40, 'satuan' => 'pouch'],
            ['nama' => 'Sabun Mandi Lifebuoy Total 10 110g', 'kategori' => 'Sabun & Detergen', 'harga_beli' => 3800, 'harga_jual' => 5000, 'stok' => 150, 'satuan' => 'pcs'],
            ['nama' => 'Sabun Mandi Nuvo Family 76g', 'kategori' => 'Sabun & Detergen', 'harga_beli' => 2500, 'harga_jual' => 3500, 'stok' => 180, 'satuan' => 'pcs'],
            ['nama' => 'Sabun Mandi Cair Biore Guard 400ml Pouch', 'kategori' => 'Sabun & Detergen', 'harga_beli' => 19000, 'harga_jual' => 24000, 'stok' => 40, 'satuan' => 'pouch'],
            ['nama' => 'Shampoo Clear Ice Cool Menthol 160ml', 'kategori' => 'Perawatan Diri', 'harga_beli' => 22000, 'harga_jual' => 27000, 'stok' => 35, 'satuan' => 'botol'],
            ['nama' => 'Shampoo Sunsilk Black Shine 160ml', 'kategori' => 'Perawatan Diri', 'harga_beli' => 21000, 'harga_jual' => 26000, 'stok' => 40, 'satuan' => 'botol'],
            ['nama' => 'Shampoo Pantene Anti Dandruff 130ml', 'kategori' => 'Perawatan Diri', 'harga_beli' => 19000, 'harga_jual' => 24000, 'stok' => 35, 'satuan' => 'botol'],
            ['nama' => 'Pasta Gigi Pepsodent Pencegah Gigi Berlubang 190g', 'kategori' => 'Perawatan Diri', 'harga_beli' => 11500, 'harga_jual' => 14500, 'stok' => 80, 'satuan' => 'tube'],
            ['nama' => 'Pasta Gigi Ciptadent Fresh Mint 190g', 'kategori' => 'Perawatan Diri', 'harga_beli' => 9000, 'harga_jual' => 11500, 'stok' => 70, 'satuan' => 'tube'],
            ['nama' => 'Sikat Gigi Formula Double Action (Isi 3)', 'kategori' => 'Perawatan Diri', 'harga_beli' => 12000, 'harga_jual' => 15500, 'stok' => 50, 'satuan' => 'pack'],

            // Kebutuhan Rumah Tangga
            ['nama' => 'Pembersih Lantai Super Sol Karbol Wangi 790ml', 'kategori' => 'Kebutuhan Rumah Tangga', 'harga_beli' => 14000, 'harga_jual' => 18000, 'stok' => 45, 'satuan' => 'pouch'],
            ['nama' => 'Pembersih Lantai Wipol Karbol Cemara 750ml', 'kategori' => 'Kebutuhan Rumah Tangga', 'harga_beli' => 17000, 'harga_jual' => 21500, 'stok' => 50, 'satuan' => 'pouch'],
            ['nama' => 'Obat Nyamuk Bakar Baygon Jumbo (Isi 5)', 'kategori' => 'Kebutuhan Rumah Tangga', 'harga_beli' => 5500, 'harga_jual' => 7500, 'stok' => 60, 'satuan' => 'kotak'],
            ['nama' => 'Obat Nyamuk Semprot HIT Aerosol 600ml', 'kategori' => 'Kebutuhan Rumah Tangga', 'harga_beli' => 32000, 'harga_jual' => 38000, 'stok' => 35, 'satuan' => 'kaleng'],
            ['nama' => 'Tisu Wajah Paseo Smart 250 Lembar 2 Ply', 'kategori' => 'Kebutuhan Rumah Tangga', 'harga_beli' => 13500, 'harga_jual' => 17000, 'stok' => 80, 'satuan' => 'pack'],
            ['nama' => 'Tisu Toilet Tessa 300 Sheets', 'kategori' => 'Kebutuhan Rumah Tangga', 'harga_beli' => 4000, 'harga_jual' => 6000, 'stok' => 90, 'satuan' => 'roll'],
            ['nama' => 'Korek Api Gas Tokai', 'kategori' => 'Kebutuhan Rumah Tangga', 'harga_beli' => 2500, 'harga_jual' => 4000, 'stok' => 150, 'satuan' => 'pcs'],
            ['nama' => 'Gas LPG Pertamina 3kg (Isi Ulang)', 'kategori' => 'Kebutuhan Rumah Tangga', 'harga_beli' => 16000, 'harga_jual' => 21000, 'stok' => 50, 'satuan' => 'tabung'],
            ['nama' => 'Minyak Tanah (Per Liter)', 'kategori' => 'Kebutuhan Rumah Tangga', 'harga_beli' => 12000, 'harga_jual' => 15000, 'stok' => 20, 'satuan' => 'liter'],

            // Makanan Ringan
            ['nama' => 'Biskuit Roma Kelapa 300g', 'kategori' => 'Makanan Ringan', 'harga_beli' => 9000, 'harga_jual' => 11500, 'stok' => 60, 'satuan' => 'bungkus'],
            ['nama' => 'Biskuit Khong Guan Merah 1600g', 'kategori' => 'Makanan Ringan', 'harga_beli' => 85000, 'harga_jual' => 98000, 'stok' => 15, 'satuan' => 'kaleng'],
            ['nama' => 'Tango Wafer Coklat 130g', 'kategori' => 'Makanan Ringan', 'harga_beli' => 7000, 'harga_jual' => 9000, 'stok' => 50, 'satuan' => 'bungkus'],
            ['nama' => 'Chitato Rasa Sapi Panggang 68g', 'kategori' => 'Makanan Ringan', 'harga_beli' => 9500, 'harga_jual' => 12000, 'stok' => 70, 'satuan' => 'bungkus'],
            ['nama' => 'Qtela Keripik Singkong Balado 185g', 'kategori' => 'Makanan Ringan', 'harga_beli' => 14000, 'harga_jual' => 17500, 'stok' => 45, 'satuan' => 'bungkus'],
            ['nama' => 'Taro Net Seaweed 65g', 'kategori' => 'Makanan Ringan', 'harga_beli' => 6000, 'harga_jual' => 8000, 'stok' => 80, 'satuan' => 'bungkus'],
            ['nama' => 'Kacang Garuda Rosta 100g', 'kategori' => 'Makanan Ringan', 'harga_beli' => 8000, 'harga_jual' => 10500, 'stok' => 65, 'satuan' => 'bungkus'],
            ['nama' => 'Beng-Beng Share It (Isi 10)', 'kategori' => 'Makanan Ringan', 'harga_beli' => 11000, 'harga_jual' => 14000, 'stok' => 50, 'satuan' => 'pack'],
            ['nama' => 'SilverQueen Cashew 62g', 'kategori' => 'Makanan Ringan', 'harga_beli' => 13000, 'harga_jual' => 16500, 'stok' => 40, 'satuan' => 'pcs'],
            ['nama' => 'Kopiko Permen Kopi (Sebungkus)', 'kategori' => 'Makanan Ringan', 'harga_beli' => 6500, 'harga_jual' => 8500, 'stok' => 100, 'satuan' => 'bungkus'],
        ];

        foreach ($products as $p) {
            $p['created_at'] = now()->toIso8601String();
            $p['status'] = 'active';
            $p['foto'] = $this->getProductFoto($p['nama'], $p['kategori']);
            $this->firebase->insert('products', $p);
        }
        $this->info("  ✅ {$this->count(count($products))} produk");

        // 3. Seed Settings
        $this->info('⚙️ Seeding Settings...');
        $this->firebase->set('settings/store', [
            'nama_toko' => 'Toko Sembako Nurbaya',
            'alamat' => 'Jl. Pahlawan No. 45, Padang, Sumatera Barat',
            'telepon' => '0751-12345678',
            'footer' => 'Terima kasih telah berbelanja di Toko Sembako Nurbaya',
        ]);
        $this->info('  ✅ Settings toko');

        $this->newLine();
        $this->info('🎉 Firebase seeding selesai!');
        $this->warn('⚠️  PENTING: Buat akun user melalui halaman Register:');
        $this->line('  1. Register di /register untuk akun Pelanggan');
        $this->line('  2. Ubah role di Firebase Console menjadi "owner" atau "gudang" sesuai kebutuhan');

        return Command::SUCCESS;
    }

    private function count(int $n): string
    {
        return (string) $n;
    }

    private function getProductFoto(string $nama, string $kategori): string
    {
        $n = strtolower($nama);
        $k = strtolower($kategori);

        if (str_contains($n, 'beras') || str_contains($n, 'tepung') || str_contains($k, 'beras')) {
            return '/uploads/produk/beras.png';
        }
        if (str_contains($n, 'minyak') || str_contains($n, 'mentega') || str_contains($k, 'minyak')) {
            return '/uploads/produk/minyak.png';
        }
        if (str_contains($n, 'gula') || str_contains($n, 'garam') || str_contains($k, 'gula')) {
            return '/uploads/produk/gula.png';
        }
        if (str_contains($n, 'mie') || str_contains($n, 'bihun') || str_contains($n, 'soun') || str_contains($k, 'mie')) {
            return '/uploads/produk/indomie.png';
        }
        if (str_contains($n, 'susu') || str_contains($n, 'kopi') || str_contains($n, 'teh') || str_contains($n, 'sirup') || str_contains($n, 'aqua') || str_contains($n, 'pucuk') || str_contains($k, 'susu') || str_contains($k, 'minuman')) {
            return '/uploads/produk/susu.png';
        }
        if (str_contains($n, 'kecap') || str_contains($n, 'saos') || str_contains($n, 'royco') || str_contains($n, 'masako') || str_contains($n, 'bumbu') || str_contains($n, 'sasa') || str_contains($n, 'lada') || str_contains($n, 'terasi') || str_contains($n, 'santan') || str_contains($k, 'bumbu')) {
            return '/uploads/produk/kecap.png';
        }
        if (str_contains($n, 'rinso') || str_contains($n, 'daia') || str_contains($n, 'soklin') || str_contains($n, 'sunlight') || str_contains($n, 'mama') || str_contains($n, 'ekonomi') || str_contains($n, 'molto') || str_contains($n, 'downy') || str_contains($n, 'lifebuoy') || str_contains($n, 'nuvo') || str_contains($n, 'biore') || str_contains($n, 'shampoo') || str_contains($n, 'pepsodent') || str_contains($n, 'ciptadent') || str_contains($n, 'sikat') || str_contains($k, 'sabun') || str_contains($k, 'perawatan')) {
            return '/uploads/produk/detergen.png';
        }
        if (str_contains($n, 'gas') || str_contains($n, 'lpg') || str_contains($n, 'sol') || str_contains($n, 'wipol') || str_contains($n, 'baygon') || str_contains($n, 'hit') || str_contains($n, 'tisu') || str_contains($n, 'korek') || str_contains($n, 'minyak tanah') || str_contains($k, 'rumah tangga')) {
            return '/uploads/produk/gas.png';
        }

        return '/uploads/produk/indomie.png';
    }
}
