<?php

namespace App\Http\Controllers;

use App\Models\Project;
use App\Models\Skill;
use Illuminate\View\View;

class PortfolioController extends Controller
{
    public function index(): View
    {
        return view('portfolio.index', [
            'skills' => Skill::query()
                ->where('is_featured', true)
                ->orderBy('sort_order')
                ->orderBy('name')
                ->get(),
            'projects' => Project::query()
                ->where('is_featured', true)
                ->orderBy('sort_order')
                ->orderByDesc('created_at')
                ->get(),
        ]);
    }
}
