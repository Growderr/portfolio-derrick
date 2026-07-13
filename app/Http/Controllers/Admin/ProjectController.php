<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Controllers\Admin\Concerns\HandlesImageUploads;
use App\Models\Project;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class ProjectController extends Controller
{
    use HandlesImageUploads;

    public function index(): View
    {
        return view('admin.projects.index', [
            'projects' => Project::orderBy('sort_order')->orderByDesc('created_at')->paginate(10),
        ]);
    }

    public function create(): View
    {
        return view('admin.projects.create', ['project' => new Project()]);
    }

    public function store(Request $request): RedirectResponse
    {
        Project::create($this->validatedData($request));

        return redirect()->route('admin.projects.index')->with('status', 'Project berhasil ditambahkan.');
    }

    public function edit(Project $project): View
    {
        return view('admin.projects.edit', compact('project'));
    }

    public function update(Request $request, Project $project): RedirectResponse
    {
        $project->update($this->validatedData($request, $project));

        return redirect()->route('admin.projects.index')->with('status', 'Project berhasil diperbarui.');
    }

    public function destroy(Project $project): RedirectResponse
    {
        $project->delete();

        return redirect()->route('admin.projects.index')->with('status', 'Project berhasil dihapus.');
    }

    private function validatedData(Request $request, ?Project $project = null): array
    {
        $slug = $request->filled('slug') ? Str::slug($request->input('slug')) : Str::slug($request->input('title'));

        $data = $request->merge(['slug' => $slug])->validate([
            'title' => ['required', 'string', 'max:150'],
            'slug' => ['required', 'string', 'max:170', Rule::unique('projects', 'slug')->ignore($project)],
            'category' => ['nullable', 'string', 'max:100'],
            'summary' => ['nullable', 'string', 'max:300'],
            'description' => ['required', 'string', 'max:2000'],
            'role' => ['nullable', 'string', 'max:150'],
            'client' => ['nullable', 'string', 'max:150'],
            'year' => ['nullable', 'string', 'max:30'],
            'status' => ['required', 'string', 'max:50'],
            'tech_stack' => ['nullable', 'string', 'max:500'],
            'demo_url' => ['nullable', 'url', 'max:255'],
            'repo_url' => ['nullable', 'url', 'max:255'],
            'image_url' => ['nullable', 'url', 'max:255'],
            'image' => ['nullable', 'image', 'max:4096'],
            'sort_order' => ['required', 'integer', 'min:0', 'max:9999'],
            'is_featured' => ['nullable', 'boolean'],
        ]);

        $data['tech_stack'] = collect(explode(',', (string) $data['tech_stack']))
            ->map(fn (string $technology): string => trim($technology))
            ->filter()
            ->values()
            ->all();
        $data['is_featured'] = $request->boolean('is_featured');
        $data['image_url'] = $this->imageUrl($request, 'image', $project?->image_url, 'projects');
        unset($data['image']);

        return $data;
    }
}
