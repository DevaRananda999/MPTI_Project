<?php

declare(strict_types=1);

namespace App\Repositories;

class OrderItemRepository extends BaseRepository
{
    protected string $path = 'order_items';

    /**
     * Get items for a specific order.
     */
    public function getByOrder(string $orderId): array
    {
        $data = $this->firebase->get($this->path, $orderId);
        return $data ?? [];
    }

    /**
     * Save items for an order (nested under order_id).
     */
    public function saveForOrder(string $orderId, array $items): void
    {
        $this->firebase->set("{$this->path}/{$orderId}", $items);
    }
}
