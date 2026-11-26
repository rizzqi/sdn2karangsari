<?php

namespace App\Http\Controllers;

use App\Models\Announcement;

class PublicAnnouncementController extends Controller
{
    public function index()
    {
        $announcements = Announcement::active()
            ->latest('published_at')
            ->paginate(10);

        return view('announcements.index', compact('announcements'));
    }
}
