<?php

declare(strict_types=1);

namespace App\Repositories;

class ProductRepository extends BaseRepository
{
    protected string $path = 'products';

    /**
     * Get products by category.
     */
    public function findByCategory(string $category): array
    {
        return $this->findBy('kategori', $category);
    }

    /**
     * Get low stock products (stock <= threshold).
     */
    public function getLowStock(int $threshold = 10): array
    {
        $products = $this->getAll();
        return array_filter($products, function ($product) use ($threshold) {
            return isset($product['stok']) && (int) $product['stok'] <= $threshold;
        });
    }

    /**
     * Update stock for a product.
     */
    public function updateStock(string $id, int $quantity): ?array
    {
        $product = $this->find($id);
        if (!$product) {
            return null;
        }

        $newStock = (int) ($product['stok'] ?? 0) + $quantity;
        if ($newStock < 0) {
            $newStock = 0;
        }

        return $this->update($id, ['stok' => $newStock]);
    }

    /**
     * Search products by name or barcode.
     */
    public function search(string $keyword): array
    {
        $products = $this->getAll();
        return array_filter($products, function ($product) use ($keyword) {
            $nameMatch = isset($product['nama']) && stripos($product['nama'], $keyword) !== false;
            $barcodeMatch = isset($product['barcode']) && stripos($product['barcode'], $keyword) !== false;
            return $nameMatch || $barcodeMatch;
        });
    }
}
