<?php

namespace App\Http\Controllers\Public;

use App\Http\Controllers\Controller;
use App\Models\Announcement;
use Illuminate\View\View;

class AnnouncementController extends Controller
{
    public function show(Announcement $announcement): View
    {
        abort_unless($announcement->status === 'published', 404);

        return view('announcement-detail', compact('announcement'));
    }
}
