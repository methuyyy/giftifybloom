<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Setting;
use App\Models\Store;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class SettingsController extends Controller
{
    /**
     * Key pengaturan tampilan landing (sisi user) — berlaku global.
     */
    private const APPEARANCE_KEYS = [
        'hero_title',
        'hero_subtitle',
        'hero_cta_text',
        'marquee_text',
        'show_categories',
        'show_howitworks',
        'show_digital_flowers',
    ];

    /**
     * Key profil toko yang ditampilkan di halaman publik (dicerminkan dari toko utama).
     */
    private const STORE_KEYS = [
        'store_name',
        'store_tagline',
        'contact_email',
        'contact_phone',
        'contact_address',
        'store_gmaps_embed',
        'store_gmaps_link',
        'store_open_hours',
    ];

    public function index(): View
    {
        $settings = Setting::getMany([...self::APPEARANCE_KEYS, ...self::STORE_KEYS]);
        $store = $this->currentStore();

        return view('admin.settings.index', compact('settings', 'store'));
    }

    public function update(Request $request): RedirectResponse
    {
        $store = $this->currentStore();

        $rules = [
            'hero_title' => ['nullable', 'string', 'max:100'],
            'hero_subtitle' => ['nullable', 'string', 'max:255'],
            'hero_cta_text' => ['nullable', 'string', 'max:30'],
            'marquee_text' => ['nullable', 'string', 'max:1000'],
            'show_categories' => ['boolean'],
            'show_howitworks' => ['boolean'],
            'show_digital_flowers' => ['boolean'],
        ];

        if ($store !== null) {
            $rules = array_merge($rules, [
                'store_name' => ['required', 'string', 'max:120'],
                'store_username' => ['required', 'string', 'max:60', Rule::unique('stores', 'username')->ignore($store->id)],
                'store_tagline' => ['nullable', 'string', 'max:160'],
                'store_deskripsi' => ['nullable', 'string', 'max:500'],
                'contact_email' => ['nullable', 'email', 'max:120'],
                'contact_phone' => ['nullable', 'string', 'max:30'],
                'contact_address' => ['nullable', 'string', 'max:255'],
                'store_gmaps_embed' => ['nullable', 'string', 'max:2000'],
                'store_gmaps_link' => ['nullable', 'url', 'max:500'],
                'store_open_hours' => ['nullable', 'string', 'max:200'],
                'store_logo' => ['nullable', 'image', 'mimes:jpeg,png,jpg,webp', 'max:2048'],
            ]);
        }

        $data = $request->validate($rules);

        // ── Tampilan landing (global) ──
        foreach (['hero_title', 'hero_subtitle', 'hero_cta_text', 'marquee_text'] as $key) {
            Setting::set($key, $data[$key] ?? null);
        }

        foreach (['show_categories', 'show_howitworks', 'show_digital_flowers'] as $key) {
            Setting::set($key, $request->boolean($key) ? '1' : '0');
        }

        // ── Profil toko (per toko) ──
        if ($store !== null) {
            $storeData = [
                'nama' => $data['store_name'],
                'username' => $data['store_username'],
                'tagline' => $data['store_tagline'] ?? null,
                'deskripsi' => $data['store_deskripsi'] ?? null,
                'email' => $data['contact_email'] ?? null,
                'no_hp' => $data['contact_phone'] ?? null,
                'alamat' => $data['contact_address'] ?? null,
                'gmaps_embed' => $data['store_gmaps_embed'] ?? null,
                'gmaps_link' => $data['store_gmaps_link'] ?? null,
                'jam_buka' => $data['store_open_hours'] ?? null,
            ];

            if ($request->hasFile('store_logo')) {
                if ($store->logo) {
                    Storage::disk('public')->delete($store->logo);
                }

                $storeData['logo'] = $request->file('store_logo')->store('stores', 'public');
            }

            $store->update($storeData);

            // Toko utama: cerminkan ke settings global agar halaman publik ikut ter-update.
            if ($this->isPrimaryStore($store)) {
                Setting::set('store_name', $storeData['nama']);
                Setting::set('store_tagline', $storeData['tagline']);
                Setting::set('contact_email', $storeData['email']);
                Setting::set('contact_phone', $storeData['no_hp']);
                Setting::set('contact_address', $storeData['alamat']);
                Setting::set('store_gmaps_embed', $storeData['gmaps_embed']);
                Setting::set('store_gmaps_link', $storeData['gmaps_link']);
                Setting::set('store_open_hours', $storeData['jam_buka']);
            }
        }

        return back()->with('success', 'Pengaturan berhasil disimpan.');
    }

    public function reset(): RedirectResponse
    {
        Setting::query()
            ->whereIn('key', self::APPEARANCE_KEYS)
            ->delete();

        return back()->with('success', 'Tampilan landing dikembalikan ke nilai default.');
    }

    /**
     * Toko milik admin yang sedang login (null untuk super admin).
     */
    private function currentStore(): ?Store
    {
        return Auth::user()?->store;
    }

    /**
     * Toko utama = toko dengan ID terkecil (toko "Giftify Bloom").
     */
    private function isPrimaryStore(Store $store): bool
    {
        return (int) Store::query()->min('id') === $store->id;
    }
}
