<?php

declare(strict_types=1);

namespace App\Repositories;

class CartRepository extends BaseRepository
{
    protected string $path = 'carts';

    /**
     * Get cart items for a customer.
     */
    public function getCart(string $customerId): array
    {
        $data = $this->firebase->get($this->path, $customerId);
        return $data ?? [];
    }

    /**
     * Add item to cart.
     */
    public function addItem(string $customerId, string $productId, array $item): void
    {
        $this->firebase->set("{$this->path}/{$customerId}/{$productId}", $item);
    }

    /**
     * Update item quantity in cart.
     */
    public function updateItemQty(string $customerId, string $productId, int $qty): void
    {
        $ref = $this->firebase->getReference("{$this->path}/{$customerId}/{$productId}");
        $item = $ref->getValue();
        if ($item) {
            $item['qty'] = $qty;
            $item['subtotal'] = $qty * ($item['harga'] ?? 0);
            $ref->set($item);
        }
    }

    /**
     * Remove item from cart.
     */
    public function removeItem(string $customerId, string $productId): void
    {
        $this->firebase->getReference("{$this->path}/{$customerId}/{$productId}")->remove();
    }

    /**
     * Clear entire cart for a customer.
     */
    public function clearCart(string $customerId): void
    {
        $this->firebase->getReference("{$this->path}/{$customerId}")->remove();
    }

    /**
     * Get cart total.
     */
    public function getCartTotal(string $customerId): int
    {
        $items = $this->getCart($customerId);
        $total = 0;
        foreach ($items as $item) {
            $total += (int) ($item['subtotal'] ?? 0);
        }
        return $total;
    }
}
