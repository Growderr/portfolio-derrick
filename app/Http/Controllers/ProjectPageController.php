<?php

namespace App\Http\Controllers;

use App\Models\Project;
use Illuminate\Http\Request;
use Illuminate\View\View;

class ProjectPageController extends Controller
{
    public function index(Request $request): View
    {
        $technology = $request->query('technology');
        $category = $request->query('category');

        $projects = Project::query()
            ->when($category, fn ($query) => $query->where('category', $category))
            ->when($technology, fn ($query) => $query->whereJsonContains('tech_stack', $technology))
            ->orderBy('sort_order')
            ->orderByDesc('created_at')
            ->paginate(9)
            ->withQueryString();

        return view('portfolio.projects.index', [
            'projects' => $projects,
            'categories' => Project::query()->whereNotNull('category')->distinct()->orderBy('category')->pluck('category'),
            'technologies' => Project::query()->pluck('tech_stack')->flatten()->filter()->unique()->sort()->values(),
            'activeCategory' => $category,
            'activeTechnology' => $technology,
        ]);
    }

    public function show(Project $project): View
    {
        $project->load('images');

        return view('portfolio.projects.show', [
            'project' => $project,
            'relatedProjects' => Project::query()
                ->whereKeyNot($project->id)
                ->where('category', $project->category)
                ->orderBy('sort_order')
                ->take(3)
                ->get(),
        ]);
    }
}
