<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Admin\Concerns\ScopesToStore;
use App\Http\Controllers\Controller;
use App\Models\Review;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class ReviewsController extends Controller
{
    use ScopesToStore;

    public function index(Request $request): View
    {
        $query = Review::with(['product', 'user', 'order'])->latest();
        $this->scopeToStore($query);

        if ($request->boolean('featured')) {
            $query->where('is_featured', true);
        }

        $reviews = $query->paginate(20)->withQueryString();

        $featuredCount = $this->scopeToStore(Review::query())->where('is_featured', true)->count();

        return view('admin.reviews.index', compact('reviews', 'featuredCount'));
    }

    /** Pilih/batal ulasan untuk ditampilkan di landing (maksimal 3). */
    public function toggleFeatured(Review $review): RedirectResponse
    {
        $this->ensureOwnedByStore($review);

        if (! $review->is_featured) {
            $featured = $this->scopeToStore(Review::query())->where('is_featured', true)->count();

            if ($featured >= 3) {
                return back()->with('error', 'Maksimal 3 ulasan yang ditampilkan di landing. Lepas salah satu dulu.');
            }
        }

        $review->update(['is_featured' => ! $review->is_featured]);

        return back()->with('success', $review->is_featured
            ? 'Ulasan ditampilkan di landing.'
            : 'Ulasan dilepas dari landing.');
    }

    /** Setujui/sembunyikan ulasan (is_verified). */
    public function toggleApproved(Review $review): RedirectResponse
    {
        $this->ensureOwnedByStore($review);

        $review->update(['is_verified' => ! $review->is_verified]);

        return back()->with('success', $review->is_verified
            ? 'Ulasan disetujui (tampil).'
            : 'Ulasan disembunyikan.');
    }

    public function destroy(Review $review): RedirectResponse
    {
        $this->ensureOwnedByStore($review);

        $review->delete();

        return back()->with('success', 'Ulasan dihapus.');
    }

    public function reply(Request $request, Review $review): RedirectResponse
    {
        $this->ensureOwnedByStore($review);

        $request->validate([
            'admin_reply' => ['required', 'string', 'min:3', 'max:1000'],
        ]);

        $review->update([
            'admin_reply' => $request->admin_reply,
            'replied_at' => now(),
        ]);

        return back()->with('success', 'Balasan berhasil disimpan.');
    }

    public function deleteReply(Review $review): RedirectResponse
    {
        $this->ensureOwnedByStore($review);

        $review->update(['admin_reply' => null, 'replied_at' => null]);

        return back()->with('success', 'Balasan dihapus.');
    }
}
