<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Mail\MessageReplied;
use App\Models\ContactMessage;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Mail;

class MessageController extends Controller
{
    public function index()
    {
        $messages = ContactMessage::latest()->paginate(15);
        $unreadCount = ContactMessage::unread()->count();

        return view('admin.messages.index', compact('messages', 'unreadCount'));
    }

    public function show(ContactMessage $message)
    {
        if (! $message->is_read) {
            $message->update(['is_read' => true]);
        }

        return view('admin.messages.show', compact('message'));
    }

    public function reply(Request $request, ContactMessage $message)
    {
        $validated = $request->validate([
            'reply' => 'required|string|max:5000',
        ]);

        $message->update([
            'reply' => $validated['reply'],
            'replied_at' => now(),
        ]);

        Mail::to($message->email)->send(new MessageReplied($message));

        return redirect()->route('admin.messages.show', $message)
            ->with('success', 'Balasan berhasil dikirim ke ' . $message->email);
    }

    public function markAsRead(ContactMessage $message)
    {
        $message->update(['is_read' => true]);

        return redirect()->route('admin.messages.index')
            ->with('success', 'Pesan ditandai sudah dibaca.');
    }

    public function destroy(ContactMessage $message)
    {
        $message->delete();

        return redirect()->route('admin.messages.index')
            ->with('success', 'Pesan berhasil dihapus.');
    }
}
