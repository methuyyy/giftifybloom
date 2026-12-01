<?php

namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use App\Models\DigitalBouquet;
use App\Services\CartService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class DigitalBouquetController extends Controller
{
    /**
     * Display bouquets created by the authenticated user.
     */
    public function index(): View
    {
        $bouquets = DigitalBouquet::query()
            ->where('user_id', Auth::id())
            ->latest()
            ->paginate(12);

        return view('user.bouquet-gallery', compact('bouquets'));
    }

    /**
     * Simpan buket digital dari sessionStorage ke DB.
     * Dipanggil via AJAX dari halaman bouquet-preview.
     */
    public function save(Request $request)
    {
        $request->validate([
            'flower' => ['required', 'string', 'max:50', Rule::exists('bouquet_flowers', 'key')],
            'flowers' => 'nullable|array|max:8',
            'flowers.*' => ['string', Rule::exists('bouquet_flowers', 'key')],
            'flower_img' => 'nullable|string|max:255',
            'greenery' => 'nullable|string|max:50',
            'card_style' => 'nullable|string|max:50',
            'theme' => 'nullable|string|max:50',
            'recipient' => 'nullable|string|max:100',
            'message' => 'nullable|string|max:500',
            'sender' => 'nullable|string|max:100',
        ]);

        $slug = Str::random(12);

        $bouquet = DigitalBouquet::create([
            'user_id' => Auth::id(),
            'slug' => $slug,
            'flower' => $request->flower,
            'flowers' => $request->input('flowers'),
            'flower_img' => $request->flower_img ?? '',
            'greenery' => $request->greenery,
            'card_style' => $request->card_style,
            'theme' => $request->theme,
            'recipient' => $request->recipient,
            'message' => $request->message,
            'sender' => $request->sender,
            'share_url' => url('/bouquet/'.$slug),
        ]);

        return response()->json([
            'success' => true,
            'slug' => $slug,
            'share_url' => $bouquet->share_url,
            'saved' => true,
        ]);
    }

    /**
     * "Beli Sekarang": simpan buket digital lalu arahkan langsung ke halaman checkout.
     */
    public function buy(Request $request, CartService $cart): RedirectResponse
    {
        $validated = $request->validate([
            'slug' => 'nullable|string|max:20',
            'flower' => ['required', 'string', 'max:50', Rule::exists('bouquet_flowers', 'key')],
            'flowers' => 'nullable|array|max:8',
            'flowers.*' => ['string', Rule::exists('bouquet_flowers', 'key')],
            'flower_img' => 'nullable|string|max:255',
            'greenery' => 'nullable|string|max:50',
            'card_style' => 'nullable|string|max:50',
            'theme' => 'nullable|string|max:50',
            'recipient' => 'nullable|string|max:100',
            'message' => 'nullable|string|max:500',
            'sender' => 'nullable|string|max:100',
        ]);

        $attributes = [
            'flower' => $validated['flower'],
            'flowers' => $validated['flowers'] ?? [$validated['flower']],
            'flower_img' => $validated['flower_img'] ?? '',
            'greenery' => $validated['greenery'] ?? null,
            'card_style' => $validated['card_style'] ?? null,
            'theme' => $validated['theme'] ?? null,
            'recipient' => $validated['recipient'] ?? null,
            'message' => $validated['message'] ?? null,
            'sender' => $validated['sender'] ?? null,
        ];

        // Pakai buket yang sudah tersimpan di galeri (hasil auto-save pada
        // halaman preview) agar tidak membuat duplikat.
        $bouquet = DigitalBouquet::where('slug', $validated['slug'] ?? '')
            ->where('user_id', Auth::id())
            ->first();

        if ($bouquet !== null) {
            $bouquet->update($attributes);
        } else {
            $slug = Str::random(12);

            $bouquet = DigitalBouquet::create($attributes + [
                'user_id' => Auth::id(),
                'slug' => $slug,
                'share_url' => url('/bouquet/'.$slug),
            ]);
        }

        $flowerCount = $bouquet->flowerCount();

        $cart->setDigitalBouquet([
            'id' => null,
            'cart_item_id' => null,
            'name' => __('Digital Bouquet').' ('.$flowerCount.' '.__('flowers').')',
            'tag' => __('Digital Bouquet'),
            'price' => $bouquet->price(),
            'img' => '',
            'qty' => 1,
        ]);

        return redirect()->route('checkout');
    }

    /**
     * Tampilkan buket digital via share link publik.
     */
    public function show(string $slug)
    {
        $bouquet = DigitalBouquet::where('slug', $slug)->firstOrFail();

        return view('user.bouquet-view', compact('bouquet'));
    }

    /**
     * Hapus buket dari galeri (hanya milik user sendiri).
     */
    public function destroy(string $slug)
    {
        $bouquet = DigitalBouquet::where('slug', $slug)
            ->where('user_id', Auth::id())
            ->firstOrFail();

        $bouquet->delete();

        return response()->json(['success' => true]);
    }
}
