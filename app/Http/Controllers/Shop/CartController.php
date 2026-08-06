<?php

declare(strict_types=1);

namespace App\Http\Controllers\Shop;

use App\Http\Controllers\Controller;
use App\Services\CartService;
use App\Services\ProductService;
use Illuminate\Http\Request;

class CartController extends Controller
{
    protected CartService $cartService;
    protected ProductService $productService;

    public function __construct(CartService $cartService, ProductService $productService)
    {
        $this->cartService = $cartService;
        $this->productService = $productService;
    }

    public function index()
    {
        $user = session('user');
        $cartItems = $this->cartService->getCart($user['uid']);
        $total = $this->cartService->getTotal($user['uid']);
        return view('shop.cart', compact('cartItems', 'total'));
    }

    public function add(Request $request)
    {
        $request->validate([
            'product_id' => 'required|string',
            'qty' => 'nullable|integer|min:1',
        ]);

        $user = session('user');
        $product = $this->productService->find($request->product_id);

        if (!$product) {
            return back()->with('error', 'Produk tidak ditemukan.');
        }

        $product['product_id'] = $request->product_id;
        $qty = (int) ($request->qty ?? 1);

        $this->cartService->addItem($user['uid'], $product, $qty);
        return back()->with('success', 'Produk berhasil ditambahkan ke keranjang!');
    }

    public function update(Request $request, string $productId)
    {
        $request->validate(['qty' => 'required|integer|min:0']);

        $user = session('user');
        $this->cartService->updateQty($user['uid'], $productId, (int) $request->qty);

        return back()->with('success', 'Keranjang berhasil diperbarui!');
    }

    public function remove(string $productId)
    {
        $user = session('user');
        $this->cartService->removeItem($user['uid'], $productId);
        return back()->with('success', 'Produk berhasil dihapus dari keranjang!');
    }
}
