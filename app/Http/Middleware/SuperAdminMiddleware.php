<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;

class SuperAdminMiddleware
{
    public function handle(Request $request, Closure $next): Response
    {
        if (! Auth::check()) {
            return redirect()->route('admin.login')
                ->with('error', 'Silakan login untuk mengakses panel Super Admin.');
        }

        if (Auth::user()->role !== 'super_admin') {
            return redirect()->route('admin.dashboard')
                ->with('error', 'Hanya Super Admin yang memiliki akses ke halaman tersebut.');
        }

        return $next($request);
    }
}
