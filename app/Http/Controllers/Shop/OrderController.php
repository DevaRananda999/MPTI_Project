<?php

declare(strict_types=1);

namespace App\Http\Controllers\Shop;

use App\Http\Controllers\Controller;
use App\Services\OrderService;
use Illuminate\Http\Request;

class OrderController extends Controller
{
    protected OrderService $orderService;

    public function __construct(OrderService $orderService)
    {
        $this->orderService = $orderService;
    }

    public function index()
    {
        $user = session('user');
        $orders = $this->orderService->getByCustomer($user['uid']);
        return view('shop.pesanan.index', compact('orders'));
    }

    public function show(string $id)
    {
        $order = $this->orderService->find($id);
        if (!$order) {
            return redirect()->route('shop.pesanan.index')->with('error', 'Pesanan tidak ditemukan.');
        }
        return view('shop.pesanan.show', compact('order', 'id'));
    }

    public function uploadBukti(Request $request, string $id)
    {
        $request->validate(['bukti_bayar' => 'required|image|max:2048']);

        $this->orderService->uploadBuktiBayar($id, $request->file('bukti_bayar'));
        return back()->with('success', 'Bukti pembayaran berhasil diupload!');
    }

    public function updateStatus(Request $request, string $id)
    {
        $request->validate(['status' => 'required|in:completed,cancelled']);
        $user = session('user');
        $order = $this->orderService->find($id);

        if (!$order || ($order['customer_id'] ?? '') !== $user['uid']) {
            return back()->with('error', 'Pesanan tidak ditemukan.');
        }

        $this->orderService->updateStatus($id, $request->status, $user);

        $msg = $request->status === 'completed' ? 'Terima kasih! Pesanan telah dikonfirmasi selesai.' : 'Pesanan berhasil dibatalkan.';
        return back()->with('success', $msg);
    }
}
