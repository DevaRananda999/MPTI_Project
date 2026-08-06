<?php

declare(strict_types=1);

namespace App\Http\Controllers\Gudang;

use App\Http\Controllers\Controller;
use App\Services\ProductService;
use App\Services\CategoryService;
use Illuminate\Http\Request;

class ProductController extends Controller
{
    protected ProductService $productService;
    protected CategoryService $categoryService;

    public function __construct(ProductService $productService, CategoryService $categoryService)
    {
        $this->productService = $productService;
        $this->categoryService = $categoryService;
    }

    public function index(Request $request)
    {
        $page = (int) $request->get('page', 1);
        $search = $request->get('search');
        $category = $request->get('kategori');
        $products = $this->productService->paginate($page, 15, $search, $category);
        $categories = $this->categoryService->getAll();
        return view('gudang.produk.index', compact('products', 'categories', 'search', 'category'));
    }

    public function create()
    {
        $categories = $this->categoryService->getAll();
        return view('gudang.produk.create', compact('categories'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'nama' => 'required|string|max:200',
            'kategori' => 'required|string',
            'harga_beli' => 'required|numeric|min:0',
            'harga_jual' => 'required|numeric|min:0',
            'stok' => 'required|integer|min:0',
            'satuan' => 'required|string|max:50',
            'foto' => 'nullable|image|max:2048',
        ]);

        $user = session('user');
        $this->productService->create($request->except('_token'), $user);
        return redirect()->route('gudang.produk.index')->with('success', 'Produk berhasil ditambahkan!');
    }

    public function edit(string $id)
    {
        $product = $this->productService->find($id);
        if (!$product) {
            return redirect()->route('gudang.produk.index')->with('error', 'Produk tidak ditemukan.');
        }
        $categories = $this->categoryService->getAll();
        return view('gudang.produk.edit', compact('product', 'categories', 'id'));
    }

    public function update(Request $request, string $id)
    {
        $request->validate([
            'nama' => 'required|string|max:200',
            'kategori' => 'required|string',
            'harga_beli' => 'required|numeric|min:0',
            'harga_jual' => 'required|numeric|min:0',
            'stok' => 'required|integer|min:0',
            'satuan' => 'required|string|max:50',
        ]);

        $user = session('user');
        $this->productService->update($id, $request->except(['_token', '_method']), $user);
        return redirect()->route('gudang.produk.index')->with('success', 'Produk berhasil diperbarui!');
    }

    public function destroy(string $id)
    {
        $user = session('user');
        $this->productService->delete($id, $user);
        return redirect()->route('gudang.produk.index')->with('success', 'Produk berhasil dihapus!');
    }
}
