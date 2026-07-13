<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Admin\Concerns\HandlesImageUploads;
use App\Http\Controllers\Controller;
use App\Models\Project;
use App\Models\ProjectImage;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class ProjectImageController extends Controller
{
    use HandlesImageUploads;

    public function store(Request $request, Project $project): RedirectResponse
    {
        $data = $request->validate([
            'image_url' => ['nullable', 'url', 'max:255'],
            'image' => ['nullable', 'image', 'max:4096'],
            'caption' => ['nullable', 'string', 'max:180'],
            'sort_order' => ['required', 'integer', 'min:0', 'max:9999'],
        ]);

        $data['image_url'] = $this->imageUrl($request, 'image', null, 'project-documentation');
        unset($data['image']);

        if (! $data['image_url']) {
            return back()->withErrors(['image' => 'Upload foto atau isi URL gambar dulu ya.']);
        }

        $project->images()->create($data);

        return redirect()->route('admin.projects.edit', $project)->with('status', 'Foto dokumentasi ditambahkan.');
    }

    public function destroy(Project $project, ProjectImage $image): RedirectResponse
    {
        abort_unless($image->project_id === $project->id, 404);

        $image->delete();

        return redirect()->route('admin.projects.edit', $project)->with('status', 'Foto dokumentasi dihapus.');
    }
}
