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
        $query = User::whereNotIn('role', ['admin', 'super_admin'])->latest();

        if ($request->filled('search')) {
            $query->where(function ($q) use ($request) {
                $q->where('nama', 'like', '%'.$request->search.'%')
                    ->orWhere('email', 'like', '%'.$request->search.'%')
                    ->orWhere('username', 'like', '%'.$request->search.'%')
                    ->orWhere('no_hp', 'like', '%'.$request->search.'%');
            });
        }

        if ($request->filled('status')) {
            if ($request->status === 'blocked') {
                $query->where('is_blocked', 1);
            } elseif ($request->status === 'verified') {
                $query->where('is_verified', 1)->where('is_blocked', 0);
            } elseif ($request->status === 'unverified') {
                $query->where('is_verified', 0)->where('is_blocked', 0);
            }
        }

        $customers = $query->paginate(10)->withQueryString();

        $total = User::whereNotIn('role', ['admin', 'super_admin'])->count();
        $verified = User::whereNotIn('role', ['admin', 'super_admin'])->where('is_verified', 1)->where('is_blocked', 0)->count();
        $unverified = User::whereNotIn('role', ['admin', 'super_admin'])->where('is_verified', 0)->where('is_blocked', 0)->count();
        $blocked = User::whereNotIn('role', ['admin', 'super_admin'])->where('is_blocked', 1)->count();
        $thisMonth = User::whereNotIn('role', ['admin', 'super_admin'])
            ->whereMonth('created_at', now()->month)
            ->whereYear('created_at', now()->year)
            ->count();

        return view('admin.customers.index', compact(
            'customers', 'total', 'verified', 'unverified', 'blocked', 'thisMonth'
        ));
    }

    public function create()
    {
        return view('admin.customers.create');
    }

    public function store(Request $request)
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
            'role' => 'user',
            'is_verified' => 0,
        ]);

        return redirect()->route('admin.customers.index')
            ->with('success', 'Pelanggan "'.$validated['nama'].'" berhasil ditambahkan.');
    }

    public function show(User $customer)
    {
        $customer->load('orders', 'addresses');

        $totalOrders = $customer->orders()->count();
        $totalSpending = $customer->orders()->sum('total') ?? 0;

        return view('admin.customers.show', compact('customer', 'totalOrders', 'totalSpending'));
    }

    public function edit(User $customer)
    {
        abort_if(in_array($customer->role, ['admin', 'super_admin']), 403);

        return view('admin.customers.edit', compact('customer'));
    }

    public function update(Request $request, User $customer)
    {
        abort_if(in_array($customer->role, ['admin', 'super_admin']), 403);

        $validated = $request->validate([
            'nama' => 'required|string|max:100',
            'username' => ['required', 'string', 'max:50', Rule::unique('users', 'username')->ignore($customer->id)],
            'email' => ['required', 'email', 'max:100', Rule::unique('users', 'email')->ignore($customer->id)],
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

        $customer->update($data);

        return redirect()->route('admin.customers.index')
            ->with('success', 'Data pelanggan "'.$customer->nama.'" berhasil diperbarui.');
    }

    public function destroy(User $customer)
    {
        abort_if(in_array($customer->role, ['admin', 'super_admin']), 403);

        $nama = $customer->nama;
        $customer->delete();

        return redirect()->route('admin.customers.index')
            ->with('success', 'Pelanggan "'.$nama.'" berhasil dihapus.');
    }

    public function setAccountStatus(Request $request, User $customer)
    {
        abort_if(in_array($customer->role, ['admin', 'super_admin']), 403);

        $request->validate([
            'account_status' => 'required|in:verified,unverified,blocked',
        ]);

        $customer->update([
            'is_verified' => $request->account_status === 'verified',
            'is_blocked' => $request->account_status === 'blocked',
        ]);

        $labels = [
            'verified' => 'diverifikasi',
            'unverified' => 'dikembalikan ke belum verifikasi',
            'blocked' => 'diblokir',
        ];

        return back()->with('success', 'Akun "'.$customer->nama.'" berhasil '.$labels[$request->account_status].'.');
    }
}
