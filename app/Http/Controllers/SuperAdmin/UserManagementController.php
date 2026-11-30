<?php

namespace App\Http\Controllers\SuperAdmin;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class UserManagementController extends Controller
{
    public function index(Request $request): View
    {
        $query = User::whereIn('role', ['customer', 'user'])->latest();

        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('nama', 'like', "%{$search}%")
                    ->orWhere('email', 'like', "%{$search}%")
                    ->orWhere('username', 'like', "%{$search}%")
                    ->orWhere('no_hp', 'like', "%{$search}%");
            });
        }

        if ($request->filled('status')) {
            $query->where('is_verified', $request->status === 'verified' ? 1 : 0);
        }

        $users = $query->paginate(10)->withQueryString();

        $total = User::whereIn('role', ['customer', 'user'])->count();
        $verified = User::whereIn('role', ['customer', 'user'])->where('is_verified', 1)->count();
        $unverified = User::whereIn('role', ['customer', 'user'])->where('is_verified', 0)->count();
        $thisMonth = User::whereIn('role', ['customer', 'user'])
            ->whereMonth('created_at', now()->month)
            ->whereYear('created_at', now()->year)
            ->count();

        return view('SUPER_ADMIN.users.index', compact(
            'users',
            'total',
            'verified',
            'unverified',
            'thisMonth'
        ));
    }

    public function create(): View
    {
        return view('SUPER_ADMIN.users.create');
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'nama' => 'required|string|max:100',
            'username' => 'required|string|max:50|unique:users,username',
            'email' => 'required|email|max:100|unique:users,email',
            'no_hp' => 'nullable|string|max:20',
            'password' => 'required|string|min:8|confirmed',
            'role' => 'required|in:customer,user,admin',
            'is_verified' => 'boolean',
        ]);

        User::create([
            'nama' => $validated['nama'],
            'username' => $validated['username'],
            'email' => $validated['email'],
            'no_hp' => $validated['no_hp'] ?? null,
            'password' => Hash::make($validated['password']),
            'role' => $validated['role'] ?? 'customer',
            'is_verified' => $request->boolean('is_verified'),
        ]);

        return redirect()->route('super_admin.users.index')
            ->with('success', 'User/Pelanggan "'.$validated['nama'].'" berhasil ditambahkan.');
    }

    public function show(User $user): View
    {
        abort_if($user->role === 'super_admin', 403, 'Akses ditolak.');

        $user->load(['orders', 'addresses']);

        $totalOrders = $user->orders()->count();
        $totalSpending = (float) $user->orders()->sum('total');

        return view('SUPER_ADMIN.users.show', compact('user', 'totalOrders', 'totalSpending'));
    }

    public function edit(User $user): View
    {
        abort_if($user->role === 'super_admin', 403, 'Akun Super Admin tidak dapat diedit di menu ini.');

        return view('SUPER_ADMIN.users.edit', compact('user'));
    }

    public function update(Request $request, User $user): RedirectResponse
    {
        abort_if($user->role === 'super_admin', 403, 'Akun Super Admin tidak dapat diedit di menu ini.');

        $validated = $request->validate([
            'nama' => 'required|string|max:100',
            'username' => ['required', 'string', 'max:50', Rule::unique('users', 'username')->ignore($user->id)],
            'email' => ['required', 'email', 'max:100', Rule::unique('users', 'email')->ignore($user->id)],
            'no_hp' => 'nullable|string|max:20',
            'role' => 'required|in:customer,user,admin',
            'is_verified' => 'boolean',
            'password' => 'nullable|string|min:8|confirmed',
        ]);

        $data = [
            'nama' => $validated['nama'],
            'username' => $validated['username'],
            'email' => $validated['email'],
            'no_hp' => $validated['no_hp'] ?? null,
            'role' => $validated['role'],
            'is_verified' => $request->boolean('is_verified'),
        ];

        if (! empty($validated['password'])) {
            $data['password'] = Hash::make($validated['password']);
        }

        $user->update($data);

        return redirect()->route('super_admin.users.index')
            ->with('success', 'Data user "'.$user->nama.'" berhasil diperbarui.');
    }

    public function destroy(User $user): RedirectResponse
    {
        abort_if($user->role === 'super_admin', 403, 'Akun Super Admin tidak dapat dihapus di sini.');

        if ($user->id === Auth::id()) {
            return redirect()->route('super_admin.users.index')
                ->with('error', 'Anda tidak dapat menghapus akun Anda sendiri.');
        }

        $nama = $user->nama;
        $user->delete();

        return redirect()->route('super_admin.users.index')
            ->with('success', 'User "'.$nama.'" berhasil dihapus.');
    }
}
