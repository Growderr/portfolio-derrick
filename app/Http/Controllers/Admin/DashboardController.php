<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\ContactMessage;
use App\Models\BlogPost;
use App\Models\Certificate;
use App\Models\Project;
use App\Models\Skill;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function __invoke(): View
    {
        return view('admin.dashboard', [
            'skillCount' => Skill::count(),
            'projectCount' => Project::count(),
            'certificateCount' => Certificate::count(),
            'postCount' => BlogPost::count(),
            'messageCount' => ContactMessage::count(),
            'unreadMessages' => ContactMessage::whereNull('read_at')->count(),
            'latestMessages' => ContactMessage::latest()->take(5)->get(),
        ]);
    }
}
