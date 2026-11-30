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

class AdminManagementController extends Controller
{
    public function index(Request $request): View
    {
        $query = User::where('role', 'admin')->latest();

        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('nama', 'like', "%{$search}%")
                    ->orWhere('email', 'like', "%{$search}%")
                    ->orWhere('username', 'like', "%{$search}%")
                    ->orWhere('no_hp', 'like', "%{$search}%");
            });
        }

        $admins = $query->paginate(10)->withQueryString();
        $totalAdmins = User::where('role', 'admin')->count();
        $verifiedAdmins = User::where('role', 'admin')->where('is_verified', true)->count();

        return view('SUPER_ADMIN.admins.index', compact('admins', 'totalAdmins', 'verifiedAdmins'));
    }

    public function create(): View
    {
        return view('SUPER_ADMIN.admins.create');
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'nama' => 'required|string|max:100',
            'username' => 'required|string|max:50|unique:users,username',
            'email' => 'required|email|max:100|unique:users,email',
            'no_hp' => 'nullable|string|max:20',
            'password' => 'required|string|min:8|confirmed',
        ]);

        User::create([
            'nama' => $validated['nama'],
            'username' => $validated['username'],
            'email' => $validated['email'],
            'no_hp' => $validated['no_hp'] ?? null,
            'password' => Hash::make($validated['password']),
            'role' => 'admin',
            'is_verified' => true,
        ]);

        return redirect()->route('super_admin.admins.index')
            ->with('success', 'Admin "'.$validated['nama'].'" berhasil ditambahkan.');
    }

    public function edit(User $admin): View
    {
        abort_if($admin->role !== 'admin', 403, 'Hanya akun Admin yang dapat dikelola di halaman ini.');

        return view('SUPER_ADMIN.admins.edit', compact('admin'));
    }

    public function update(Request $request, User $admin): RedirectResponse
    {
        abort_if($admin->role !== 'admin', 403, 'Hanya akun Admin yang dapat dikelola di halaman ini.');

        $validated = $request->validate([
            'nama' => 'required|string|max:100',
            'username' => ['required', 'string', 'max:50', Rule::unique('users', 'username')->ignore($admin->id)],
            'email' => ['required', 'email', 'max:100', Rule::unique('users', 'email')->ignore($admin->id)],
            'no_hp' => 'nullable|string|max:20',
            'is_verified' => 'boolean',
            'password' => 'nullable|string|min:8|confirmed',
        ]);

        $data = [
            'nama' => $validated['nama'],
            'username' => $validated['username'],
            'email' => $validated['email'],
            'no_hp' => $validated['no_hp'] ?? null,
            'is_verified' => $request->boolean('is_verified'),
        ];

        if (! empty($validated['password'])) {
            $data['password'] = Hash::make($validated['password']);
        }

        $admin->update($data);

        return redirect()->route('super_admin.admins.index')
            ->with('success', 'Data Admin "'.$admin->nama.'" berhasil diperbarui.');
    }

    public function destroy(User $admin): RedirectResponse
    {
        abort_if($admin->role !== 'admin', 403, 'Hanya akun Admin yang dapat dihapus di sini.');

        if ($admin->id === Auth::id()) {
            return redirect()->route('super_admin.admins.index')
                ->with('error', 'Anda tidak dapat menghapus akun Anda sendiri.');
        }

        $nama = $admin->nama;
        $admin->delete();

        return redirect()->route('super_admin.admins.index')
            ->with('success', 'Admin "'.$nama.'" berhasil dihapus.');
    }
}
