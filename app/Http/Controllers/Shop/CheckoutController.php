<?php

declare(strict_types=1);

namespace App\Http\Controllers\Shop;

use App\Http\Controllers\Controller;
use App\Services\CartService;
use App\Services\OrderService;
use App\Services\CustomerService;
use Illuminate\Http\Request;

class CheckoutController extends Controller
{
    protected CartService $cartService;
    protected OrderService $orderService;
    protected CustomerService $customerService;

    public function __construct(CartService $cartService, OrderService $orderService, CustomerService $customerService)
    {
        $this->cartService = $cartService;
        $this->orderService = $orderService;
        $this->customerService = $customerService;
    }

    public function index()
    {
        $user = session('user');
        $cartItems = $this->cartService->getCart($user['uid']);
        $total = $this->cartService->getTotal($user['uid']);
        $customer = $this->customerService->find($user['uid']);

        if (empty($cartItems)) {
            return redirect()->route('shop.cart')->with('error', 'Keranjang belanja kosong.');
        }

        return view('shop.checkout', compact('cartItems', 'total', 'customer'));
    }

    public function process(Request $request)
    {
        $request->validate([
            'nama' => 'required|string|max:100',
            'alamat' => 'required|string|max:500',
            'telepon' => 'required|string|max:20',
            'metode_pembayaran' => 'required|in:transfer_bca,transfer_bri,transfer_mandiri,cod,ewallet',
        ]);

        $user = session('user');
        $checkoutData = $request->only(['nama', 'alamat', 'telepon', 'metode_pembayaran', 'ongkir']);
        $checkoutData['ongkir'] = (int) ($request->ongkir ?? 0);

        $order = $this->orderService->createFromCart($user['uid'], $checkoutData);

        if (!$order) {
            return back()->with('error', 'Gagal memproses pesanan. Keranjang kosong.');
        }

        return redirect()->route('shop.pesanan.show', $order['order_id'])
            ->with('success', 'Pesanan berhasil dibuat! Silakan upload bukti pembayaran.');
    }
}
