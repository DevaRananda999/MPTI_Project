<?php

declare(strict_types=1);

namespace App\Http\Controllers\Owner;

use App\Http\Controllers\Controller;
use App\Services\CustomerService;
use Illuminate\Http\Request;

class CustomerController extends Controller
{
    protected CustomerService $customerService;

    public function __construct(CustomerService $customerService)
    {
        $this->customerService = $customerService;
    }

    public function index(Request $request)
    {
        $page = (int) $request->get('page', 1);
        $search = $request->get('search');
        $customers = $this->customerService->paginate($page, 15, $search);
        return view('owner.pelanggan.index', compact('customers', 'search'));
    }

    public function show(string $id)
    {
        $customer = $this->customerService->find($id);
        if (!$customer) {
            return redirect()->route('owner.pelanggan.index')->with('error', 'Pelanggan tidak ditemukan.');
        }
        return view('owner.pelanggan.show', compact('customer', 'id'));
    }

    public function destroy(string $id)
    {
        $user = session('user');
        $this->customerService->delete($id, $user);
        return redirect()->route('owner.pelanggan.index')->with('success', 'Pelanggan berhasil dihapus!');
    }
}
