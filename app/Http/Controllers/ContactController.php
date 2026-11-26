<?php

namespace App\Http\Controllers;

use App\Models\ContactMessage;
use App\Models\SchoolProfile;
use Illuminate\Http\Request;

class ContactController extends Controller
{
    public function index()
    {
        $profile = SchoolProfile::instance();

        return view('contact.index', compact('profile'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name'    => 'required|string|max:255',
            'email'   => 'required|email|max:255',
            'subject' => 'required|string|max:255',
            'message' => 'required|string|max:5000',
        ]);

        ContactMessage::create($validated);

        return redirect()->route('public.contact.index')
            ->with('success', 'Pesan berhasil dikirim. Terima kasih telah menghubungi kami.');
    }
}
