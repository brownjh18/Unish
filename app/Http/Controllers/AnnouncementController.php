<?php

namespace App\Http\Controllers;

use App\Models\Announcement;

class AnnouncementController extends Controller
{
    public function index()
    {
        $user = auth()->user();

        $announcements = Announcement::query()
            ->published()
            ->forAudience($user->role)
            ->with('author')
            ->latest('published_at')
            ->paginate(12);

        return view('announcements.index', compact('announcements'));
    }
}
