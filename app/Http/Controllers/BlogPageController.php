<?php

namespace App\Http\Controllers;

use App\Models\BlogPost;
use Illuminate\Support\HtmlString;
use Illuminate\Support\Str;
use Illuminate\View\View;

class BlogPageController extends Controller
{
    public function index(): View
    {
        return view('portfolio.blog.index', [
            'posts' => BlogPost::query()->published()->orderByDesc('published_at')->paginate(9),
        ]);
    }

    public function show(BlogPost $post): View
    {
        abort_unless($post->is_published, 404);

        return view('portfolio.blog.show', [
            'post' => $post,
            'body' => new HtmlString(Str::markdown($post->body)),
        ]);
    }
}
