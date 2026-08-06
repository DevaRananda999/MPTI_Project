<?php

declare(strict_types=1);

namespace App\Repositories;

class StockHistoryRepository extends BaseRepository
{
    protected string $path = 'stock_history';

    /**
     * Get history by product.
     */
    public function getByProduct(string $productId): array
    {
        return $this->findBy('product_id', $productId);
    }

    /**
     * Get history by type (masuk/keluar).
     */
    public function getByType(string $type): array
    {
        return $this->findBy('jenis', $type);
    }

    /**
     * Get recent history.
     */
    public function getRecent(int $limit = 20): array
    {
        $data = $this->getAll();
        uasort($data, function ($a, $b) {
            return strcmp($b['tanggal'] ?? '', $a['tanggal'] ?? '');
        });
        return array_slice($data, 0, $limit, true);
    }
}
