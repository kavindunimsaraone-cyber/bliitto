<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Announcement;
use App\Models\ContactMessage;
use App\Models\News;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function __invoke(): View
    {
        return view('admin.dashboard', [
            'publishedNews' => News::query()->published()->count(),
            'draftNews' => News::query()->where('published', false)->count(),
            'totalNews' => News::query()->count(),
            'activeAnnouncements' => Announcement::query()->active()->count(),
            'hiddenAnnouncements' => Announcement::query()->where('active', false)->count(),
            'unreadMessages' => ContactMessage::query()->unread()->count(),
            'recentNews' => News::query()->latestFirst()->limit(5)->get(),
            'recentAnnouncements' => Announcement::query()->latestFirst()->limit(5)->get(),
            'recentMessages' => ContactMessage::query()->latest()->limit(5)->get(),
        ]);
    }
}
