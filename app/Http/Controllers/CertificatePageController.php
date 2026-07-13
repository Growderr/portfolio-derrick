<?php

namespace App\Http\Controllers;

use App\Models\Certificate;
use Illuminate\View\View;

class CertificatePageController extends Controller
{
    public function __invoke(): View
    {
        return view('portfolio.certificates', [
            'certificates' => Certificate::query()->orderBy('sort_order')->orderByDesc('issued_at')->get(),
        ]);
    }
}
