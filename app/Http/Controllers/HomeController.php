<?php

namespace App\Http\Controllers;

use App\Models\Course;
use App\Models\Material;
use Illuminate\View\View;

class HomeController extends Controller
{
    public function __invoke(): View
    {
        return view('home', [
            'courses' => Course::query()
                ->published()
                ->where('status', Course::STATUS_AVAILABLE)
                ->with('plans')
                ->orderBy('sort_order')
                ->take(3)
                ->get(),
            'materials' => Material::query()
                ->orderBy('sort_order')
                ->take(3)
                ->get(),
        ]);
    }
}
