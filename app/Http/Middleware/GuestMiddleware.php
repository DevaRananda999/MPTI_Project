<?php

declare(strict_types=1);

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

/**
 * GuestMiddleware - Redirects authenticated users away from guest-only pages.
 */
class GuestMiddleware
{
    public function handle(Request $request, Closure $next): Response
    {
        if (session()->has('user')) {
            $user = session('user');
            return match ($user['role'] ?? '') {
                'owner' => redirect()->route('owner.dashboard'),
                'gudang' => redirect()->route('gudang.dashboard'),
                'pelanggan' => redirect()->route('shop.index'),
                default => redirect('/'),
            };
        }

        return $next($request);
    }
}
