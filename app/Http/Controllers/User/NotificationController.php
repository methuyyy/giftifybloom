<?php

namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class NotificationController extends Controller
{
    /** Daftar seluruh notifikasi in-app milik user. */
    public function index(Request $request): View
    {
        $notifications = $request->user()
            ->notifications()
            ->paginate(15);

        $unreadCount = $request->user()->unreadNotifications()->count();

        return view('user.notifications', compact('notifications', 'unreadCount'));
    }

    /** Tandai satu notifikasi sudah dibaca, lalu arahkan ke halaman terkait. */
    public function markAsRead(Request $request, string $id): RedirectResponse
    {
        $notification = $request->user()->notifications()->findOrFail($id);
        $notification->markAsRead();

        return redirect($notification->data['url'] ?? route('account'));
    }

    /** Tandai semua notifikasi sudah dibaca. */
    public function markAllAsRead(Request $request): RedirectResponse
    {
        $request->user()->unreadNotifications->markAsRead();

        return back()->with('success', 'Semua notifikasi ditandai sudah dibaca.');
    }
}
