<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Admin\Concerns\HandlesImageUploads;
use App\Http\Controllers\Controller;
use App\Models\BlogPost;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class BlogPostController extends Controller
{
    use HandlesImageUploads;

    public function index(): View
    {
        return view('admin.blog.index', [
            'posts' => BlogPost::query()->orderByDesc('published_at')->orderByDesc('created_at')->paginate(10),
        ]);
    }

    public function create(): View
    {
        return view('admin.blog.create', ['post' => new BlogPost(['published_at' => now()])]);
    }

    public function store(Request $request): RedirectResponse
    {
        BlogPost::create($this->validatedData($request));

        return redirect()->route('admin.blog.index')->with('status', 'Journal post added.');
    }

    public function edit(BlogPost $blog): View
    {
        return view('admin.blog.edit', ['post' => $blog]);
    }

    public function update(Request $request, BlogPost $blog): RedirectResponse
    {
        $blog->update($this->validatedData($request, $blog));

        return redirect()->route('admin.blog.index')->with('status', 'Journal post updated.');
    }

    public function destroy(BlogPost $blog): RedirectResponse
    {
        $blog->delete();

        return redirect()->route('admin.blog.index')->with('status', 'Journal post deleted.');
    }

    private function validatedData(Request $request, ?BlogPost $post = null): array
    {
        $slug = $request->filled('slug') ? Str::slug($request->input('slug')) : Str::slug($request->input('title'));

        $data = $request->merge(['slug' => $slug])->validate([
            'title' => ['required', 'string', 'max:180'],
            'slug' => ['required', 'string', 'max:200', Rule::unique('blog_posts', 'slug')->ignore($post)],
            'excerpt' => ['nullable', 'string', 'max:400'],
            'body' => ['required', 'string'],
            'cover_url' => ['nullable', 'url', 'max:255'],
            'cover' => ['nullable', 'image', 'max:4096'],
            'category' => ['nullable', 'string', 'max:100'],
            'tags' => ['nullable', 'string', 'max:400'],
            'published_at' => ['nullable', 'date'],
            'sort_order' => ['required', 'integer', 'min:0', 'max:9999'],
            'is_published' => ['nullable', 'boolean'],
        ]);

        $data['tags'] = collect(explode(',', (string) $data['tags']))->map(fn ($tag) => trim($tag))->filter()->values()->all();
        $data['is_published'] = $request->boolean('is_published');
        $data['cover_url'] = $this->imageUrl($request, 'cover', $post?->cover_url, 'blog');
        unset($data['cover']);

        return $data;
    }
}
