<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rule;

class CustomerController extends Controller
{
    public function index(Request $request)
    {
        $query = User::where('role', 'user')->latest();

        if ($request->filled('search')) {
            $query->where(function ($q) use ($request) {
                $q->where('nama', 'like', '%' . $request->search . '%')
                  ->orWhere('email', 'like', '%' . $request->search . '%')
                  ->orWhere('username', 'like', '%' . $request->search . '%')
                  ->orWhere('no_hp', 'like', '%' . $request->search . '%');
            });
        }

        if ($request->filled('status')) {
            $query->where('is_verified', $request->status === 'verified' ? 1 : 0);
        }

        $customers = $query->paginate(10)->withQueryString();

        $total      = User::where('role', 'user')->count();
        $verified   = User::where('role', 'user')->where('is_verified', 1)->count();
        $unverified = User::where('role', 'user')->where('is_verified', 0)->count();
        $thisMonth  = User::where('role', 'user')
                        ->whereMonth('created_at', now()->month)
                        ->whereYear('created_at', now()->year)
                        ->count();

        return view('admin.customers.index', compact(
            'customers', 'total', 'verified', 'unverified', 'thisMonth'
        ));
    }

    public function create()
    {
        return view('admin.customers.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'nama'     => 'required|string|max:100',
            'username' => 'required|string|max:50|unique:users,username',
            'email'    => 'required|email|max:100|unique:users,email',
            'no_hp'    => 'nullable|string|max:20',
            'password' => 'required|string|min:8|confirmed',
        ]);

        User::create([
            'nama'        => $validated['nama'],
            'username'    => $validated['username'],
            'email'       => $validated['email'],
            'no_hp'       => $validated['no_hp'] ?? null,
            'password'    => Hash::make($validated['password']),
            'role'        => 'user',
            'is_verified' => 0,
        ]);

        return redirect()->route('admin.customers.index')
            ->with('success', 'Pelanggan "' . $validated['nama'] . '" berhasil ditambahkan.');
    }

    public function show(User $customer)
    {
        $customer->load('orders', 'addresses');

        $totalOrders  = $customer->orders()->count();
        $totalSpending = $customer->orders()->sum('total_harga') ?? 0;

        return view('admin.customers.show', compact('customer', 'totalOrders', 'totalSpending'));
    }

    public function edit(User $customer)
    {
        // Pastikan hanya pelanggan (role=user) yang bisa diedit di sini
        abort_if($customer->role !== 'user', 403);

        return view('admin.customers.edit', compact('customer'));
    }

    public function update(Request $request, User $customer)
    {
        abort_if($customer->role !== 'user', 403);

        $validated = $request->validate([
            'nama'        => 'required|string|max:100',
            'username'    => ['required', 'string', 'max:50', Rule::unique('users', 'username')->ignore($customer->id)],
            'email'       => ['required', 'email', 'max:100', Rule::unique('users', 'email')->ignore($customer->id)],
            'no_hp'       => 'nullable|string|max:20',
            'is_verified' => 'boolean',
            'password'    => 'nullable|string|min:8|confirmed',
        ]);

        $data = [
            'nama'        => $validated['nama'],
            'username'    => $validated['username'],
            'email'       => $validated['email'],
            'no_hp'       => $validated['no_hp'] ?? null,
            'is_verified' => $request->boolean('is_verified'),
        ];

        if (!empty($validated['password'])) {
            $data['password'] = Hash::make($validated['password']);
        }

        $customer->update($data);

        return redirect()->route('admin.customers.index')
            ->with('success', 'Data pelanggan "' . $customer->nama . '" berhasil diperbarui.');
    }

    public function destroy(User $customer)
    {
        abort_if($customer->role !== 'user', 403);

        $nama = $customer->nama;
        $customer->delete();

        return redirect()->route('admin.customers.index')
            ->with('success', 'Pelanggan "' . $nama . '" berhasil dihapus.');
    }
}
