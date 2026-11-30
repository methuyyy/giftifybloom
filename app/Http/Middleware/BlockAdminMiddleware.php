<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;

/**
 * Mencegah akun admin/super_admin mengakses area pelanggan
 * (dashboard user, checkout, dan aksi beli).
 */
class BlockAdminMiddleware
{
    public function handle(Request $request, Closure $next): Response
    {
        $user = Auth::user();

        if ($user && $user->isAdmin()) {
            return redirect()->route('admin.dashboard')
                ->with('error', 'Akun admin tidak dapat mengakses area pelanggan (belanja, checkout, dan dashboard user).');
        }

        return $next($request);
    }
}
