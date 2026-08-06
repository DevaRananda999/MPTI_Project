<?php

declare(strict_types=1);

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

/**
 * RoleMiddleware - Checks if authenticated user has the required role.
 */
class RoleMiddleware
{
    public function handle(Request $request, Closure $next, string ...$roles): Response
    {
        $user = session('user');

        if (!$user) {
            return redirect()->route('login')->with('error', 'Silakan login terlebih dahulu.');
        }

        $userRole = $user['role'] ?? '';

        if (!in_array($userRole, $roles)) {
            if (in_array($userRole, ['owner', 'gudang'])) {
                return redirect()->route($userRole . '.dashboard');
            }

            if ($userRole === 'pelanggan') {
                return redirect()->route('shop.index');
            }

            return redirect()->route('login');
        }

        return $next($request);
    }
}
