<?php

namespace App\Http\Controllers;

use App\Models\Project;
use App\Models\BlogPost;
use App\Models\Certificate;
use App\Models\Profile;
use App\Models\Skill;
use Illuminate\View\View;

class PortfolioController extends Controller
{
    public function index(): View
    {
        return view('portfolio.index', [
            'profile' => Profile::main(),
            'skills' => Skill::query()
                ->where('is_featured', true)
                ->orderBy('sort_order')
                ->orderBy('name')
                ->get(),
            'projects' => Project::query()
                ->where('is_featured', true)
                ->orderBy('sort_order')
                ->orderByDesc('created_at')
                ->take(3)
                ->get(),
            'certificates' => Certificate::query()
                ->where('is_featured', true)
                ->orderBy('sort_order')
                ->orderByDesc('issued_at')
                ->take(4)
                ->get(),
            'posts' => BlogPost::query()
                ->published()
                ->orderByDesc('published_at')
                ->take(3)
                ->get(),
        ]);
    }
}
