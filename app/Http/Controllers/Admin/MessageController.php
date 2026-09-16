<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\ContactMessage;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class MessageController extends Controller
{
    public function index()
    {
        $messages = ContactMessage::orderBy('created_at', 'desc')->get();

        // Mark all as read when inbox opened
        ContactMessage::where('is_read', false)->update(['is_read' => true]);

        return view('admin.messages.index', compact('messages'));
    }

    public function show(ContactMessage $message)
    {
        $message->update(['is_read' => true]);
        return view('admin.messages.show', compact('message'));
    }

    public function reply(Request $request, ContactMessage $message)
    {
        $request->validate([
            'reply' => ['required', 'string', 'max:3000'],
        ]);

        $message->update([
            'reply'       => $request->reply,
            'replied_at'  => now(),
            'replied_by'  => Auth::id(),
        ]);

        return redirect()->route('admin.messages.show', $message)
            ->with('success', 'Balasan berhasil dikirim!');
    }

    public function destroy(ContactMessage $message)
    {
        $message->delete();
        return redirect()->route('admin.messages')->with('success', 'Pesan dihapus.');
    }
}
