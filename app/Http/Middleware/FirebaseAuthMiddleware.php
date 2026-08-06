<?php

declare(strict_types=1);

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

/**
 * FirebaseAuthMiddleware - Checks if user is authenticated via Firebase session.
 */
class FirebaseAuthMiddleware
{
    public function handle(Request $request, Closure $next): Response
    {
        if (!session()->has('user')) {
            return redirect()->route('login')->with('error', 'Silakan login terlebih dahulu.');
        }

        // Share user data with all views
        $user = session('user');
        view()->share('authUser', $user);

        return $next($request);
    }
}
