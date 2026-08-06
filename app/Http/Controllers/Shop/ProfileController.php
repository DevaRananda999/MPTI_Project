<?php

declare(strict_types=1);

namespace App\Http\Controllers\Shop;

use App\Http\Controllers\Controller;
use App\Services\CustomerService;
use Illuminate\Http\Request;

class ProfileController extends Controller
{
    protected CustomerService $customerService;

    public function __construct(CustomerService $customerService)
    {
        $this->customerService = $customerService;
    }

    public function index()
    {
        $user = session('user');
        $customer = $this->customerService->find($user['uid']);
        return view('shop.profil', compact('customer'));
    }

    public function update(Request $request)
    {
        $request->validate([
            'nama' => 'required|string|max:100',
            'telepon' => 'nullable|string|max:20',
            'alamat' => 'nullable|string|max:500',
        ]);

        $user = session('user');
        $this->customerService->updateProfile($user['uid'], $request->only(['nama', 'telepon', 'alamat']));

        // Update session
        $user['nama'] = $request->nama;
        session(['user' => $user]);

        return back()->with('success', 'Profil berhasil diperbarui!');
    }
}
