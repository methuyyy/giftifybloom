<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Setting;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class SettingsController extends Controller
{
    /**
     * Key pengaturan tampilan landing (sisi user).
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
     * Key pengaturan profil & kontak toko.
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

    public function index()
    {
        $settings = Setting::getMany([
            ...self::APPEARANCE_KEYS,
            ...self::STORE_KEYS,
        ]);

        return view('admin.settings.index', compact('settings'));
    }

    public function update(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'hero_title' => ['nullable', 'string', 'max:100'],
            'hero_subtitle' => ['nullable', 'string', 'max:255'],
            'hero_cta_text' => ['nullable', 'string', 'max:30'],
            'marquee_text' => ['nullable', 'string', 'max:1000'],
            'show_categories' => ['boolean'],
            'show_howitworks' => ['boolean'],
            'show_digital_flowers' => ['boolean'],
            'store_name' => ['nullable', 'string', 'max:100'],
            'store_tagline' => ['nullable', 'string', 'max:150'],
            'contact_email' => ['nullable', 'email', 'max:120'],
            'contact_phone' => ['nullable', 'string', 'max:30'],
            'contact_address' => ['nullable', 'string', 'max:255'],
            'store_gmaps_embed' => ['nullable', 'string', 'max:2000'],
            'store_gmaps_link' => ['nullable', 'url', 'max:500'],
            'store_open_hours' => ['nullable', 'string', 'max:200'],
        ]);

        foreach (['hero_title', 'hero_subtitle', 'hero_cta_text', 'marquee_text'] as $key) {
            Setting::set($key, $data[$key] ?? null);
        }

        foreach (['show_categories', 'show_howitworks', 'show_digital_flowers'] as $key) {
            Setting::set($key, $request->boolean($key) ? '1' : '0');
        }

        foreach (['store_name', 'store_tagline', 'contact_email', 'contact_phone',
            'contact_address', 'store_gmaps_embed', 'store_gmaps_link', 'store_open_hours'] as $key) {
            Setting::set($key, $data[$key] ?? null);
        }

        return back()->with('success', 'Pengaturan berhasil disimpan. Perubahan tampilan langsung terlihat di halaman user.');
    }

    public function reset(): RedirectResponse
    {
        Setting::query()
            ->whereIn('key', [...self::APPEARANCE_KEYS, ...self::STORE_KEYS])
            ->delete();

        return back()->with('success', 'Semua pengaturan dikembalikan ke nilai default.');
    }
}
