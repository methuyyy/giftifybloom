<?php

namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use App\Models\ContactMessage;
use App\Models\DigitalBouquet;
use App\Models\Order;
use App\Models\UserAddress;
use App\Models\Wishlist;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class AccountController extends Controller
{
    // ── Halaman akun ─────────────────────────────────────────────────
    public function index(): View
    {
        $user = Auth::user();
        $orders = Order::where('user_id', $user->id)
            ->with(['items', 'payment'])
            ->latest()
            ->get();

        $wishlists = Wishlist::where('user_id', $user->id)
            ->with(['product' => fn ($q) => $q->with(['images' => fn ($q2) => $q2->orderBy('urutan'), 'category'])])
            ->latest()
            ->get();

        $digitalBouquets = DigitalBouquet::where('user_id', $user->id)
            ->latest()
            ->get();

        $contactMessages = ContactMessage::where('user_id', $user->id)
            ->latest()
            ->get();

        $addresses = UserAddress::where('id_user', $user->id)
            ->orderByDesc('is_default')
            ->orderBy('created_at')
            ->get();

        return view('user.account', compact('user', 'orders', 'wishlists', 'digitalBouquets', 'contactMessages', 'addresses'));
    }

    // ── Update informasi profil ───────────────────────────────────────
    public function updateProfile(Request $request)
    {
        $user = Auth::user();

        $validated = $request->validate([
            'nama' => 'required|string|max:100',
            'username' => ['required', 'string', 'max:50',
                Rule::unique('users', 'username')->ignore($user->id)],
            'email' => ['required', 'email', 'max:100',
                Rule::unique('users', 'email')->ignore($user->id)],
            'no_hp' => 'nullable|string|max:20',
        ]);

        $user->update($validated);

        return redirect()->route('account')
            ->with('success', 'Profil berhasil diperbarui.')
            ->withFragment('profil');
    }

    // ── Upload foto profil ────────────────────────────────────────────
    public function updatePhoto(Request $request)
    {
        $request->validate([
            'foto_profil' => 'required|image|mimes:jpeg,png,jpg,webp|max:2048',
        ]);

        $user = Auth::user();

        // Hapus foto lama dari storage jika ada
        if ($user->foto_profil) {
            Storage::disk('public')->delete($user->foto_profil);
        }

        $path = $request->file('foto_profil')->store('profile-photos', 'public');

        $user->update(['foto_profil' => $path]);

        return redirect()->route('account')
            ->with('success', 'Foto profil berhasil diperbarui.');
    }

    // ── Hapus foto profil ─────────────────────────────────────────────
    public function deletePhoto()
    {
        $user = Auth::user();

        if ($user->foto_profil) {
            Storage::disk('public')->delete($user->foto_profil);
            $user->update(['foto_profil' => null]);
        }

        return redirect()->route('account')
            ->with('success', 'Foto profil berhasil dihapus.');
    }

    // ── Update password ───────────────────────────────────────────────
    public function updatePassword(Request $request)
    {
        $user = Auth::user();

        $request->validate([
            'current_password' => 'required|string',
            'password' => 'required|string|min:8|confirmed',
        ]);

        if (! Hash::check($request->current_password, $user->password)) {
            return back()
                ->withErrors(['current_password' => 'Password saat ini tidak sesuai.'])
                ->withFragment('keamanan');
        }

        $user->update(['password' => Hash::make($request->password)]);

        return redirect()->route('account')
            ->with('success', 'Password berhasil diperbarui.')
            ->withFragment('keamanan');
    }

    // ── Upload bukti pembayaran ───────────────────────────────────────

    // ── Simpan alamat baru ────────────────────────────────────────────
    public function storeAddress(Request $request)
    {
        $validated = $request->validate([
            'nama_penerima' => ['required', 'string', 'max:100'],
            'no_hp' => ['required', 'string', 'max:20'],
            'alamat' => ['required', 'string', 'max:500'],
            'provinsi' => ['required', 'string', 'max:100'],
            'kota' => ['required', 'string', 'max:100'],
            'kode_pos' => ['nullable', 'string', 'max:10'],
            'catatan_khusus' => ['nullable', 'string', 'max:255'],
            'is_default' => ['boolean'],
        ]);

        $userId = Auth::id();
        $isFirst = UserAddress::where('id_user', $userId)->doesntExist();

        if (! empty($validated['is_default'])) {
            UserAddress::where('id_user', $userId)->update(['is_default' => false]);
        }

        UserAddress::create([
            ...$validated,
            'id_user' => $userId,
            'is_default' => $isFirst || ! empty($validated['is_default']),
        ]);

        return redirect()->route('account')
            ->with('success', 'Alamat berhasil ditambahkan.')
            ->withFragment('alamat');
    }

    // ── Update alamat ─────────────────────────────────────────────────
    public function updateAddress(Request $request, UserAddress $address)
    {
        abort_unless($address->id_user === Auth::id(), 403);

        $validated = $request->validate([
            'nama_penerima' => ['required', 'string', 'max:100'],
            'no_hp' => ['required', 'string', 'max:20'],
            'alamat' => ['required', 'string', 'max:500'],
            'provinsi' => ['required', 'string', 'max:100'],
            'kota' => ['required', 'string', 'max:100'],
            'kode_pos' => ['nullable', 'string', 'max:10'],
            'catatan_khusus' => ['nullable', 'string', 'max:255'],
            'is_default' => ['boolean'],
        ]);

        if (! empty($validated['is_default'])) {
            UserAddress::where('id_user', Auth::id())
                ->where('id', '!=', $address->id)
                ->update(['is_default' => false]);
        }

        $address->update($validated);

        return redirect()->route('account')
            ->with('success', 'Alamat berhasil diperbarui.')
            ->withFragment('alamat');
    }

    // ── Hapus alamat ──────────────────────────────────────────────────
    public function destroyAddress(UserAddress $address)
    {
        abort_unless($address->id_user === Auth::id(), 403);

        $wasDefault = $address->is_default;
        $address->delete();

        if ($wasDefault) {
            UserAddress::where('id_user', Auth::id())
                ->oldest()
                ->first()
                ?->update(['is_default' => true]);
        }

        return redirect()->route('account')
            ->with('success', 'Alamat berhasil dihapus.')
            ->withFragment('alamat');
    }

    // ── Set alamat utama ──────────────────────────────────────────────
    public function setDefaultAddress(UserAddress $address)
    {
        abort_unless($address->id_user === Auth::id(), 403);

        UserAddress::where('id_user', Auth::id())->update(['is_default' => false]);
        $address->update(['is_default' => true]);

        return redirect()->route('account')
            ->with('success', 'Alamat utama berhasil diubah.')
            ->withFragment('alamat');
    }

    public function uploadBuktiBayar(Request $request, string $kodeOrder)
    {
        $request->validate([
            'bukti_bayar' => 'required|image|mimes:jpeg,png,jpg,webp|max:3072',
        ]);

        $order = Order::where('kode_order', $kodeOrder)
            ->where('user_id', Auth::id())
            ->with('payment')
            ->firstOrFail();

        if (! $order->payment) {
            return back()->with('error', 'Data pembayaran tidak ditemukan.')->withFragment('pesanan');
        }

        // Hapus bukti lama jika ada
        if ($order->payment->bukti_bayar) {
            Storage::disk('public')->delete($order->payment->bukti_bayar);
        }

        $path = $request->file('bukti_bayar')->store('bukti-bayar', 'public');

        $order->payment->update([
            'bukti_bayar' => $path,
            'bukti_dikirim_at' => now(),
        ]);

        return redirect()->route('account')
            ->with('success', 'Bukti pembayaran berhasil dikirim. Admin akan memverifikasi dalam 1×24 jam.')
            ->withFragment('pesanan');
    }
}
