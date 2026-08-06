<?php

declare(strict_types=1);

namespace App\Http\Controllers\Gudang;

use App\Http\Controllers\Controller;
use App\Services\CategoryService;
use Illuminate\Http\Request;

class CategoryController extends Controller
{
    protected CategoryService $categoryService;

    public function __construct(CategoryService $categoryService)
    {
        $this->categoryService = $categoryService;
    }

    public function index(Request $request)
    {
        $page = (int) $request->get('page', 1);
        $search = $request->get('search');
        $categories = $this->categoryService->paginate($page, 15, $search);
        return view('gudang.kategori.index', compact('categories', 'search'));
    }

    public function store(Request $request)
    {
        $request->validate(['nama' => 'required|string|max:100']);
        $user = session('user');
        $this->categoryService->create($request->only('nama'), $user);
        return redirect()->route('gudang.kategori.index')->with('success', 'Kategori berhasil ditambahkan!');
    }

    public function update(Request $request, string $id)
    {
        $request->validate(['nama' => 'required|string|max:100']);
        $user = session('user');
        $this->categoryService->update($id, $request->only('nama'), $user);
        return redirect()->route('gudang.kategori.index')->with('success', 'Kategori berhasil diperbarui!');
    }

    public function destroy(string $id)
    {
        $user = session('user');
        $this->categoryService->delete($id, $user);
        return redirect()->route('gudang.kategori.index')->with('success', 'Kategori berhasil dihapus!');
    }
}
