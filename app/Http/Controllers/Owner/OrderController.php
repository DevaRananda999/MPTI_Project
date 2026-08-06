<?php

declare(strict_types=1);

namespace App\Http\Controllers\Owner;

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

    public function index(Request $request)
    {
        $page = (int) $request->get('page', 1);
        $status = $request->get('status');
        $orders = $this->orderService->paginate($page, 15, $status);
        
        $allOrders = $this->orderService->getAll();
        $counts = [
            'all' => count($allOrders),
            'pending' => count(array_filter($allOrders, fn($o) => ($o['status'] ?? '') === 'pending')),
            'confirmed' => count(array_filter($allOrders, fn($o) => ($o['status'] ?? '') === 'confirmed')),
            'processing' => count(array_filter($allOrders, fn($o) => ($o['status'] ?? '') === 'processing')),
            'shipped' => count(array_filter($allOrders, fn($o) => ($o['status'] ?? '') === 'shipped')),
            'completed' => count(array_filter($allOrders, fn($o) => ($o['status'] ?? '') === 'completed')),
            'cancelled' => count(array_filter($allOrders, fn($o) => ($o['status'] ?? '') === 'cancelled')),
        ];

        return view('owner.pesanan.index', compact('orders', 'status', 'counts'));
    }

    public function show(string $id)
    {
        $order = $this->orderService->find($id);
        if (!$order) {
            return redirect()->route('owner.pesanan.index')->with('error', 'Pesanan tidak ditemukan.');
        }
        return view('owner.pesanan.show', compact('order', 'id'));
    }

    public function updateStatus(Request $request, string $id)
    {
        $request->validate(['status' => 'required|in:pending,confirmed,processing,shipped,completed,cancelled']);
        $user = session('user');
        $this->orderService->updateStatus($id, $request->status, $user);
        return back()->with('success', 'Status pesanan berhasil diperbarui!');
    }
}
