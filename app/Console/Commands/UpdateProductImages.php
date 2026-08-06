<?php

declare(strict_types=1);

namespace App\Console\Commands;

use App\Services\FirebaseService;
use Illuminate\Console\Command;

class UpdateProductImages extends Command
{
    protected $signature = 'firebase:update-images';
    protected $description = 'Attach realistic image paths to all products in Firebase';

    protected FirebaseService $firebase;

    public function __construct(FirebaseService $firebase)
    {
        parent::__construct();
        $this->firebase = $firebase;
    }

    public function handle(): int
    {
        $this->info('🖼️ Updating product images in Firebase database...');

        $products = $this->firebase->getAll('products');
        if (empty($products)) {
            $this->warn('No products found in Firebase.');
            return Command::SUCCESS;
        }

        $count = 0;
        foreach ($products as $id => $product) {
            $nama = $product['nama'] ?? '';
            $kategori = $product['kategori'] ?? '';
            $foto = $this->getProductFoto($nama, $kategori);

            $this->firebase->update('products', (string)$id, ['foto' => $foto]);
            $count++;
        }

        $this->info("✅ Successfully updated images for {$count} products!");
        return Command::SUCCESS;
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
