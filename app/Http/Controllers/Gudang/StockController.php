<?php

declare(strict_types=1);

namespace App\Http\Controllers\Gudang;

use App\Http\Controllers\Controller;
use App\Services\StockService;
use App\Services\ProductService;
use Illuminate\Http\Request;

class StockController extends Controller
{
    protected StockService $stockService;
    protected ProductService $productService;

    public function __construct(StockService $stockService, ProductService $productService)
    {
        $this->stockService = $stockService;
        $this->productService = $productService;
    }

    public function index()
    {
        $products = $this->productService->getAll();
        $lowStock = $this->stockService->getLowStock();
        $summary = $this->stockService->getSummary();
        return view('gudang.stok.index', compact('products', 'lowStock', 'summary'));
    }

    public function stockIn(Request $request)
    {
        $request->validate([
            'product_id' => 'required|string',
            'jumlah' => 'required|integer|min:1',
        ]);

        $user = session('user');
        $result = $this->stockService->stockIn($request->product_id, (int) $request->jumlah, $user);

        if (!$result) {
            return back()->with('error', 'Produk tidak ditemukan.');
        }

        return back()->with('success', 'Barang masuk berhasil dicatat!');
    }

    public function stockOut(Request $request)
    {
        $request->validate([
            'product_id' => 'required|string',
            'jumlah' => 'required|integer|min:1',
        ]);

        $user = session('user');
        $result = $this->stockService->stockOut($request->product_id, (int) $request->jumlah, $user);

        if (!$result) {
            return back()->with('error', 'Stok tidak mencukupi atau produk tidak ditemukan.');
        }

        return back()->with('success', 'Barang keluar berhasil dicatat!');
    }

    public function history(Request $request)
    {
        $type = $request->get('jenis');
        $history = $this->stockService->getHistory($type);
        return view('gudang.stok.riwayat', compact('history', 'type'));
    }
}
