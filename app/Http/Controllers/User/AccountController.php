<?php

namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use App\Models\Order;
use App\Models\Wishlist;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rule;

class AccountController extends Controller
{
    // ── Halaman akun ─────────────────────────────────────────────────
    public function index()
    {
        $user   = Auth::user();
        $orders = Order::where('user_id', $user->id)
            ->with(['items', 'payment'])
            ->latest()
            ->get();

        $wishlists = Wishlist::where('user_id', $user->id)
            ->with(['product' => fn ($q) => $q->with(['images' => fn ($q2) => $q2->orderBy('urutan'), 'category'])])
            ->latest()
            ->get();

        return view('user.account', compact('user', 'orders', 'wishlists'));
    }

    // ── Update informasi profil ───────────────────────────────────────
    public function updateProfile(Request $request)
    {
        $user = Auth::user();

        $validated = $request->validate([
            'nama'     => 'required|string|max:100',
            'username' => ['required', 'string', 'max:50',
                           Rule::unique('users', 'username')->ignore($user->id)],
            'email'    => ['required', 'email', 'max:100',
                           Rule::unique('users', 'email')->ignore($user->id)],
            'no_hp'    => 'nullable|string|max:20',
        ]);

        $user->update($validated);

        return redirect()->route('account')
            ->with('success', 'Profil berhasil diperbarui.')
            ->withFragment('profil');
    }

    // ── Update password ───────────────────────────────────────────────
    public function updatePassword(Request $request)
    {
        $user = Auth::user();

        $request->validate([
            'current_password'      => 'required|string',
            'password'              => 'required|string|min:8|confirmed',
        ]);

        if (!Hash::check($request->current_password, $user->password)) {
            return back()
                ->withErrors(['current_password' => 'Password saat ini tidak sesuai.'])
                ->withFragment('keamanan');
        }

        $user->update(['password' => Hash::make($request->password)]);

        return redirect()->route('account')
            ->with('success', 'Password berhasil diperbarui.')
            ->withFragment('keamanan');
    }
}
