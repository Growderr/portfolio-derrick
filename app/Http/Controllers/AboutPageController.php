<?php

namespace App\Http\Controllers;

use App\Models\Profile;
use App\Models\Skill;
use Illuminate\View\View;

class AboutPageController extends Controller
{
    public function __invoke(): View
    {
        return view('portfolio.about', [
            'profile' => Profile::main(),
            'skills' => Skill::query()->orderBy('sort_order')->orderBy('name')->get()->groupBy(fn ($skill) => $skill->category ?: 'General'),
        ]);
    }
}
