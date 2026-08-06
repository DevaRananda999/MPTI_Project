<?php

declare(strict_types=1);

namespace App\Repositories;

class OrderRepository extends BaseRepository
{
    protected string $path = 'orders';

    /**
     * Get orders by customer ID.
     */
    public function findByCustomer(string $customerId): array
    {
        return $this->findBy('customer_id', $customerId);
    }

    /**
     * Get orders by status.
     */
    public function findByStatus(string $status): array
    {
        return $this->findBy('status', $status);
    }

    /**
     * Get today's orders.
     */
    public function getToday(): array
    {
        $today = date('Y-m-d');
        $orders = $this->getAll();
        return array_filter($orders, function ($order) use ($today) {
            return isset($order['tanggal']) && str_starts_with($order['tanggal'], $today);
        });
    }

    /**
     * Get orders within a date range.
     */
    public function getByDateRange(string $startDate, string $endDate): array
    {
        $orders = $this->getAll();
        return array_filter($orders, function ($order) use ($startDate, $endDate) {
            if (!isset($order['tanggal'])) {
                return false;
            }
            $orderDate = substr($order['tanggal'], 0, 10);
            return $orderDate >= $startDate && $orderDate <= $endDate;
        });
    }

    /**
     * Get new/pending orders count.
     */
    public function getNewOrdersCount(): int
    {
        $orders = $this->findByStatus('pending');
        return count($orders);
    }
}
