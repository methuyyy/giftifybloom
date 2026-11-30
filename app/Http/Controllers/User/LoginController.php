<?php

namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use App\Services\CartService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class LoginController extends Controller
{
    public function __construct(private CartService $cartService) {}

    public function showLoginForm(Request $request): View
    {
        // Simpan URL tujuan ke session agar redirect()->intended() bisa bekerja
        // setelah login berhasil (misalnya dari tombol "Login untuk Checkout").
        if ($request->filled('redirect')) {
            $redirect = $request->query('redirect');
            // Pastikan URL masih di domain yang sama (hindari open redirect)
            if (str_starts_with($redirect, url('/'))) {
                session()->put('url.intended', $redirect);
            }
        }

        return view('user.login');
    }

    public function login(Request $request): RedirectResponse
    {
        $credentials = $request->validate([
            'email' => ['required', 'email'],
            'password' => ['required'],
        ]);

        if (Auth::attempt($credentials, $request->boolean('remember'))) {
            $request->session()->regenerate();

            // Merge cart session ke DB setelah login
            $this->cartService->mergeSessionToDb(Auth::id());

            // Redirect admin/super_admin ke dashboard, user ke home
            if (Auth::user()->role === 'super_admin') {
                return redirect()->route('super_admin.dashboard');
            }
            if (Auth::user()->role === 'admin') {
                return redirect()->route('admin.dashboard');
            }

            return redirect()->intended('/');
        }

        return back()->withErrors([
            'email' => 'The provided credentials do not match our records.',
        ])->onlyInput('email');
    }

    public function logout(Request $request): RedirectResponse
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect('/');
    }
}
