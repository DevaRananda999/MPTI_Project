<?php

declare(strict_types=1);

namespace App\Services;

use App\Repositories\CartRepository;

class CartService
{
    protected CartRepository $cartRepo;

    public function __construct(CartRepository $cartRepo)
    {
        $this->cartRepo = $cartRepo;
    }

    public function getCart(string $customerId): array
    {
        return $this->cartRepo->getCart($customerId);
    }

    public function addItem(string $customerId, array $product, int $qty = 1): void
    {
        $productId = $product['product_id'] ?? '';
        $existingCart = $this->cartRepo->getCart($customerId);

        if (isset($existingCart[$productId])) {
            $newQty = (int)($existingCart[$productId]['qty'] ?? 0) + $qty;
            $this->cartRepo->updateItemQty($customerId, $productId, $newQty);
        } else {
            $item = [
                'product_id' => $productId,
                'nama' => $product['nama'] ?? '',
                'harga' => (int)($product['harga_jual'] ?? 0),
                'qty' => $qty,
                'subtotal' => $qty * (int)($product['harga_jual'] ?? 0),
                'foto' => $product['foto'] ?? '',
                'satuan' => $product['satuan'] ?? 'pcs',
            ];
            $this->cartRepo->addItem($customerId, $productId, $item);
        }
    }

    public function updateQty(string $customerId, string $productId, int $qty): void
    {
        if ($qty <= 0) {
            $this->cartRepo->removeItem($customerId, $productId);
        } else {
            $this->cartRepo->updateItemQty($customerId, $productId, $qty);
        }
    }

    public function removeItem(string $customerId, string $productId): void
    {
        $this->cartRepo->removeItem($customerId, $productId);
    }

    public function clearCart(string $customerId): void
    {
        $this->cartRepo->clearCart($customerId);
    }

    public function getTotal(string $customerId): int
    {
        return $this->cartRepo->getCartTotal($customerId);
    }

    public function getItemCount(string $customerId): int
    {
        $cart = $this->getCart($customerId);
        $count = 0;
        foreach ($cart as $item) {
            $count += (int)($item['qty'] ?? 0);
        }
        return $count;
    }
}
