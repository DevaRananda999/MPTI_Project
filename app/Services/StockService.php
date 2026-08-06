<?php

declare(strict_types=1);

namespace App\Services;

use App\Repositories\ProductRepository;
use App\Repositories\StockHistoryRepository;
use App\Repositories\ActivityLogRepository;

class StockService
{
    protected ProductRepository $productRepo;
    protected StockHistoryRepository $historyRepo;
    protected ActivityLogRepository $logRepo;

    public function __construct(
        ProductRepository $productRepo,
        StockHistoryRepository $historyRepo,
        ActivityLogRepository $logRepo
    ) {
        $this->productRepo = $productRepo;
        $this->historyRepo = $historyRepo;
        $this->logRepo = $logRepo;
    }

    /**
     * Record incoming stock (Barang Masuk).
     */
    public function stockIn(string $productId, int $jumlah, ?array $user = null): ?array
    {
        $product = $this->productRepo->find($productId);
        if (!$product) {
            return null;
        }

        $this->productRepo->updateStock($productId, $jumlah);

        $historyId = app(FirebaseService::class)->generateId();
        $history = [
            'history_id' => $historyId,
            'product_id' => $productId,
            'produk' => $product['nama'] ?? '',
            'jenis' => 'masuk',
            'jumlah' => $jumlah,
            'stok_sebelum' => (int)($product['stok'] ?? 0),
            'stok_sesudah' => (int)($product['stok'] ?? 0) + $jumlah,
            'tanggal' => now()->toIso8601String(),
            'user' => $user ? $user['nama'] : 'System',
            'user_id' => $user ? $user['uid'] : '',
        ];

        $this->historyRepo->create($history, $historyId);

        if ($user) {
            $this->logRepo->log($user['uid'], $user['nama'], 'Barang Masuk', "Stok masuk {$jumlah} " . ($product['satuan'] ?? 'pcs') . " - {$product['nama']}");
        }

        return $history;
    }

    /**
     * Record outgoing stock (Barang Keluar).
     */
    public function stockOut(string $productId, int $jumlah, ?array $user = null): ?array
    {
        $product = $this->productRepo->find($productId);
        if (!$product) {
            return null;
        }

        $currentStock = (int)($product['stok'] ?? 0);
        if ($jumlah > $currentStock) {
            return null;
        }

        $this->productRepo->updateStock($productId, -$jumlah);

        $historyId = app(FirebaseService::class)->generateId();
        $history = [
            'history_id' => $historyId,
            'product_id' => $productId,
            'produk' => $product['nama'] ?? '',
            'jenis' => 'keluar',
            'jumlah' => $jumlah,
            'stok_sebelum' => $currentStock,
            'stok_sesudah' => $currentStock - $jumlah,
            'tanggal' => now()->toIso8601String(),
            'user' => $user ? $user['nama'] : 'System',
            'user_id' => $user ? $user['uid'] : '',
        ];

        $this->historyRepo->create($history, $historyId);

        if ($user) {
            $this->logRepo->log($user['uid'], $user['nama'], 'Barang Keluar', "Stok keluar {$jumlah} " . ($product['satuan'] ?? 'pcs') . " - {$product['nama']}");
        }

        return $history;
    }

    /**
     * Get stock history.
     */
    public function getHistory(?string $type = null, int $limit = 50): array
    {
        if ($type) {
            $data = $this->historyRepo->getByType($type);
        } else {
            $data = $this->historyRepo->getAll();
        }

        uasort($data, fn($a, $b) => strcmp($b['tanggal'] ?? '', $a['tanggal'] ?? ''));
        return array_slice($data, 0, $limit, true);
    }

    /**
     * Get low stock products.
     */
    public function getLowStock(int $threshold = 10): array
    {
        return $this->productRepo->getLowStock($threshold);
    }

    /**
     * Get stock summary counts.
     */
    public function getSummary(): array
    {
        $today = date('Y-m-d');
        $history = $this->historyRepo->getAll();

        $masukHariIni = 0;
        $keluarHariIni = 0;

        foreach ($history as $h) {
            if (isset($h['tanggal']) && str_starts_with($h['tanggal'], $today)) {
                if (($h['jenis'] ?? '') === 'masuk') {
                    $masukHariIni += (int)($h['jumlah'] ?? 0);
                } else {
                    $keluarHariIni += (int)($h['jumlah'] ?? 0);
                }
            }
        }

        return [
            'masuk_hari_ini' => $masukHariIni,
            'keluar_hari_ini' => $keluarHariIni,
            'low_stock_count' => count($this->getLowStock()),
        ];
    }
}
