<?php

declare(strict_types=1);

namespace App\Services;

use App\Repositories\OrderRepository;
use App\Repositories\OrderItemRepository;
use App\Repositories\ProductRepository;
use App\Repositories\CartRepository;
use App\Repositories\ActivityLogRepository;

class OrderService
{
    protected OrderRepository $orderRepo;
    protected OrderItemRepository $orderItemRepo;
    protected ProductRepository $productRepo;
    protected CartRepository $cartRepo;
    protected ActivityLogRepository $logRepo;

    public function __construct(
        OrderRepository $orderRepo,
        OrderItemRepository $orderItemRepo,
        ProductRepository $productRepo,
        CartRepository $cartRepo,
        ActivityLogRepository $logRepo
    ) {
        $this->orderRepo = $orderRepo;
        $this->orderItemRepo = $orderItemRepo;
        $this->productRepo = $productRepo;
        $this->cartRepo = $cartRepo;
        $this->logRepo = $logRepo;
    }

    public function getAll(): array
    {
        return $this->orderRepo->getAll();
    }

    public function paginate(int $page = 1, int $perPage = 15, ?string $status = null): array
    {
        $orders = $this->getAll();

        if ($status) {
            $orders = array_filter($orders, fn($o) => ($o['status'] ?? '') === $status);
        }

        uasort($orders, fn($a, $b) => strcmp($b['tanggal'] ?? '', $a['tanggal'] ?? ''));

        $total = count($orders);
        $totalPages = max(1, (int) ceil($total / $perPage));
        $offset = ($page - 1) * $perPage;

        return [
            'data' => array_slice($orders, $offset, $perPage, true),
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
        $order = $this->orderRepo->find($id);
        if ($order) {
            $order['items'] = $this->orderItemRepo->getByOrder($id);
        }
        return $order;
    }

    public function createFromCart(string $customerId, array $checkoutData): ?array
    {
        $cartItems = $this->cartRepo->getCart($customerId);
        if (empty($cartItems)) {
            return null;
        }

        $firebase = app(FirebaseService::class);
        $orderId = $firebase->generateOrderNumber();
        $subtotal = 0;
        $orderItems = [];

        foreach ($cartItems as $key => $item) {
            $itemSubtotal = (int)($item['harga'] ?? 0) * (int)($item['qty'] ?? 0);
            $subtotal += $itemSubtotal;

            $orderItems[$key] = [
                'product_id' => $item['product_id'] ?? $key,
                'nama_produk' => $item['nama'] ?? '',
                'qty' => (int)($item['qty'] ?? 0),
                'harga' => (int)($item['harga'] ?? 0),
                'subtotal' => $itemSubtotal,
            ];

            // Reduce stock
            $productId = $item['product_id'] ?? $key;
            $this->productRepo->updateStock($productId, -((int)($item['qty'] ?? 0)));
        }

        $ongkir = (int)($checkoutData['ongkir'] ?? 0);
        $total = $subtotal + $ongkir;

        $orderData = [
            'order_id' => $orderId,
            'customer_id' => $customerId,
            'customer_nama' => $checkoutData['nama'] ?? '',
            'alamat' => $checkoutData['alamat'] ?? '',
            'tanggal' => now()->toIso8601String(),
            'status' => 'pending',
            'subtotal' => $subtotal,
            'ongkir' => $ongkir,
            'total' => $total,
            'metode_pembayaran' => $checkoutData['metode_pembayaran'] ?? 'transfer',
            'bukti_bayar' => '',
            'created_at' => now()->toIso8601String(),
        ];

        $this->orderRepo->create($orderData, $orderId);
        $this->orderItemRepo->saveForOrder($orderId, $orderItems);
        $this->cartRepo->clearCart($customerId);

        $this->logRepo->log($customerId, $checkoutData['nama'] ?? '', 'Pesanan Baru', "Pesanan #{$orderId} sebesar Rp " . number_format($total, 0, ',', '.'));

        return $orderData;
    }

    public function updateStatus(string $orderId, string $status, ?array $user = null): ?array
    {
        $result = $this->orderRepo->update($orderId, ['status' => $status]);

        if ($user && $result) {
            $statusLabels = [
                'pending' => 'Menunggu',
                'confirmed' => 'Dikonfirmasi',
                'processing' => 'Diproses',
                'shipped' => 'Dikirim',
                'completed' => 'Selesai',
                'cancelled' => 'Dibatalkan',
            ];
            $label = $statusLabels[$status] ?? $status;
            $this->logRepo->log($user['uid'], $user['nama'], 'Update Pesanan', "Pesanan #{$orderId} diubah ke: {$label}");
        }

        return $result;
    }

    public function uploadBuktiBayar(string $orderId, $file): ?array
    {
        $filename = 'bukti_' . $orderId . '_' . time() . '.' . $file->getClientOriginalExtension();
        $file->move(public_path('uploads/bukti'), $filename);
        $path = '/uploads/bukti/' . $filename;

        return $this->orderRepo->update($orderId, ['bukti_bayar' => $path]);
    }

    public function getByCustomer(string $customerId): array
    {
        $orders = $this->orderRepo->findByCustomer($customerId);
        uasort($orders, fn($a, $b) => strcmp($b['tanggal'] ?? '', $a['tanggal'] ?? ''));
        return $orders;
    }

    public function getToday(): array
    {
        return $this->orderRepo->getToday();
    }

    public function getByDateRange(string $start, string $end): array
    {
        return $this->orderRepo->getByDateRange($start, $end);
    }

    public function getNewOrdersCount(): int
    {
        return $this->orderRepo->getNewOrdersCount();
    }

    public function getRecent(int $limit = 10): array
    {
        $orders = $this->getAll();
        uasort($orders, fn($a, $b) => strcmp($b['tanggal'] ?? '', $a['tanggal'] ?? ''));
        return array_slice($orders, 0, $limit, true);
    }
}
