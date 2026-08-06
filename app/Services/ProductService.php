<?php

declare(strict_types=1);

namespace App\Services;

use App\Repositories\ProductRepository;
use App\Repositories\CategoryRepository;
use App\Repositories\ActivityLogRepository;

class ProductService
{
    protected ProductRepository $productRepo;
    protected CategoryRepository $categoryRepo;
    protected ActivityLogRepository $logRepo;

    public function __construct(
        ProductRepository $productRepo,
        CategoryRepository $categoryRepo,
        ActivityLogRepository $logRepo
    ) {
        $this->productRepo = $productRepo;
        $this->categoryRepo = $categoryRepo;
        $this->logRepo = $logRepo;
    }

    public function getAll(): array
    {
        return $this->productRepo->getAll();
    }

    public function paginate(int $page = 1, int $perPage = 15, ?string $search = null, ?string $category = null): array
    {
        $allProducts = $this->productRepo->getAll();

        if ($search) {
            $allProducts = array_filter($allProducts, function ($p) use ($search) {
                return (isset($p['nama']) && stripos($p['nama'], $search) !== false)
                    || (isset($p['barcode']) && stripos($p['barcode'], $search) !== false);
            });
        }

        if ($category) {
            $allProducts = array_filter($allProducts, function ($p) use ($category) {
                return isset($p['kategori']) && $p['kategori'] === $category;
            });
        }

        uasort($allProducts, fn($a, $b) => strcmp($b['created_at'] ?? '', $a['created_at'] ?? ''));

        $total = count($allProducts);
        $totalPages = max(1, (int) ceil($total / $perPage));
        $offset = ($page - 1) * $perPage;
        $items = array_slice($allProducts, $offset, $perPage, true);

        return [
            'data' => $items,
            'current_page' => $page,
            'per_page' => $perPage,
            'total' => $total,
            'total_pages' => $totalPages,
            'has_prev' => $page > 1,
            'has_next' => $page < $totalPages,
        ];
    }

    public function find(string $id): ?array
    {
        return $this->productRepo->find($id);
    }

    public function create(array $data, ?array $user = null): array
    {
        $id = app(FirebaseService::class)->generateId();
        $data['product_id'] = $id;
        $data['stok'] = (int) ($data['stok'] ?? 0);
        $data['harga_beli'] = (int) ($data['harga_beli'] ?? 0);
        $data['harga_jual'] = (int) ($data['harga_jual'] ?? 0);

        if (isset($data['foto']) && $data['foto'] instanceof \Illuminate\Http\UploadedFile) {
            $data['foto'] = $this->uploadFoto($data['foto']);
        }

        $result = $this->productRepo->create($data, $id);

        if ($user) {
            $this->logRepo->log($user['uid'], $user['nama'], 'Tambah Produk', "Menambahkan produk: {$data['nama']}");
        }

        return $result;
    }

    public function update(string $id, array $data, ?array $user = null): ?array
    {
        if (isset($data['foto']) && $data['foto'] instanceof \Illuminate\Http\UploadedFile) {
            $data['foto'] = $this->uploadFoto($data['foto']);
        }

        if (isset($data['stok'])) {
            $data['stok'] = (int) $data['stok'];
        }
        if (isset($data['harga_beli'])) {
            $data['harga_beli'] = (int) $data['harga_beli'];
        }
        if (isset($data['harga_jual'])) {
            $data['harga_jual'] = (int) $data['harga_jual'];
        }

        $result = $this->productRepo->update($id, $data);

        if ($user && $result) {
            $this->logRepo->log($user['uid'], $user['nama'], 'Edit Produk', "Mengedit produk: " . ($data['nama'] ?? $id));
        }

        return $result;
    }

    public function delete(string $id, ?array $user = null): bool
    {
        $product = $this->find($id);
        $result = $this->productRepo->delete($id);

        if ($user && $result && $product) {
            $this->logRepo->log($user['uid'], $user['nama'], 'Hapus Produk', "Menghapus produk: {$product['nama']}");
        }

        return $result;
    }

    public function getLowStock(int $threshold = 10): array
    {
        return $this->productRepo->getLowStock($threshold);
    }

    public function search(string $keyword): array
    {
        return $this->productRepo->search($keyword);
    }

    protected function uploadFoto(\Illuminate\Http\UploadedFile $file): string
    {
        $filename = 'produk_' . time() . '_' . uniqid() . '.' . $file->getClientOriginalExtension();
        $file->move(public_path('uploads/produk'), $filename);
        return '/uploads/produk/' . $filename;
    }

    public function count(): int
    {
        return $this->productRepo->count();
    }

    public function getLatest(int $limit = 8): array
    {
        $products = $this->getAll();
        uasort($products, fn($a, $b) => strcmp($b['created_at'] ?? '', $a['created_at'] ?? ''));
        return array_slice($products, 0, $limit, true);
    }
}
