<?php

declare(strict_types=1);

namespace App\Http\Controllers\Shop;

use App\Http\Controllers\Controller;
use App\Services\ProductService;
use App\Services\CategoryService;
use App\Services\OrderService;
use Illuminate\Http\Request;

class ShopController extends Controller
{
    protected ProductService $productService;
    protected CategoryService $categoryService;
    protected OrderService $orderService;

    public function __construct(ProductService $productService, CategoryService $categoryService, OrderService $orderService)
    {
        $this->productService = $productService;
        $this->categoryService = $categoryService;
        $this->orderService = $orderService;
    }

    public function landing()
    {
        $categories = $this->categoryService->getAll();
        $featuredProducts = $this->productService->getLatest(8);
        $flashSaleProducts = array_slice($featuredProducts, 0, 4);

        return view('landing', compact('categories', 'featuredProducts', 'flashSaleProducts'));
    }

    public function index(Request $request)
    {
        $page = (int) $request->get('page', 1);
        $search = $request->get('search');
        $category = $request->get('kategori');
        $products = $this->productService->paginate($page, 12, $search, $category);
        $categories = $this->categoryService->getAll();
        $latestProducts = $this->productService->getLatest(4);

        return view('shop.index', compact('products', 'categories', 'search', 'category', 'latestProducts'));
    }

    public function show(string $id)
    {
        $product = $this->productService->find($id);
        if (!$product) {
            return redirect()->route('shop.index')->with('error', 'Produk tidak ditemukan.');
        }
        $product['id'] = $id;
        return view('shop.show', compact('product', 'id'));
    }

    public function dashboard()
    {
        $user = session('user');
        $latestProducts = $this->productService->getLatest(8);
        $categories = $this->categoryService->getAll();
        $orders = [];

        if ($user) {
            $orders = $this->orderService->getByCustomer($user['uid']);
            $orders = array_slice($orders, 0, 5, true);
        }

        return view('shop.index', [
            'products' => $this->productService->paginate(1, 12),
            'categories' => $categories,
            'latestProducts' => $latestProducts,
            'search' => null,
            'category' => null,
        ]);
    }
}
