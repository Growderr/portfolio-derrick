<?php

namespace App\Http\Controllers;

use App\Models\Profile;
use Illuminate\View\View;

class ContactPageController extends Controller
{
    public function __invoke(): View
    {
        return view('portfolio.contact', ['profile' => Profile::main()]);
    }
}
