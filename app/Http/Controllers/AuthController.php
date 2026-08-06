<?php

declare(strict_types=1);

namespace App\Http\Controllers;

use App\Services\AuthService;
use Illuminate\Http\Request;

class AuthController extends Controller
{
    protected AuthService $authService;

    public function __construct(AuthService $authService)
    {
        $this->authService = $authService;
    }

    public function showLogin()
    {
        return view('auth.login');
    }

    public function login(Request $request)
    {
        $request->validate([
            'email' => 'required|email',
            'password' => 'required|min:6',
        ]);

        $user = $this->authService->login($request->email, $request->password);

        if (!$user) {
            return back()->with('error', 'Email atau password salah.')->withInput();
        }

        // Remember me
        if ($request->has('remember')) {
            session()->put('remember_token', true);
            config(['session.lifetime' => 43200]); // 30 days
        }

        return match ($user['role'] ?? '') {
            'owner' => redirect()->route('owner.dashboard')->with('success', 'Selamat datang, ' . ($user['nama'] ?? 'Admin') . '!'),
            'gudang' => redirect()->route('gudang.dashboard')->with('success', 'Selamat datang, ' . ($user['nama'] ?? 'Petugas Gudang') . '!'),
            'pelanggan' => redirect()->route('shop.index')->with('success', 'Selamat datang, ' . ($user['nama'] ?? 'Pelanggan') . '!'),
            default => redirect('/')->with('success', 'Login berhasil.'),
        };
    }

    public function showAdminLogin()
    {
        return redirect()->route('login');
    }

    public function adminLogin(Request $request)
    {
        return $this->login($request);
    }

    public function showRegister()
    {
        return view('auth.register');
    }

    public function register(Request $request)
    {
        $request->validate([
            'nama' => 'required|string|max:100',
            'email' => 'required|email',
            'password' => 'required|min:6|confirmed',
            'telepon' => 'nullable|string|max:20',
            'alamat' => 'nullable|string|max:255',
        ]);

        try {
            $this->authService->register($request->all());
            return redirect()->route('login')->with('success', 'Registrasi berhasil! Silakan login.');
        } catch (\Exception $e) {
            $message = 'Registrasi gagal.';
            if (str_contains($e->getMessage(), 'EMAIL_EXISTS')) {
                $message = 'Email sudah terdaftar.';
            }
            return back()->with('error', $message)->withInput();
        }
    }

    public function logout()
    {
        $this->authService->logout();
        return redirect()->route('login')->with('success', 'Berhasil logout.');
    }

    public function showForgotPassword()
    {
        return view('auth.forgot-password');
    }

    public function forgotPassword(Request $request)
    {
        $request->validate(['email' => 'required|email']);

        $sent = $this->authService->sendPasswordResetEmail($request->email);

        if ($sent) {
            return back()->with('success', 'Link reset password telah dikirim ke email Anda.');
        }

        return back()->with('error', 'Gagal mengirim link reset password.')->withInput();
    }
}
