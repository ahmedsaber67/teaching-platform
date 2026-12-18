<?php

namespace App\Http\Controllers;

use App\Models\Material;
use Illuminate\Http\Request;
use Illuminate\View\View;

class MaterialController extends Controller
{
    public function index(Request $request): View
    {
        $track = $request->query('track');
        $type = $request->query('type');

        return view('materials.index', [
            'materials' => Material::query()
                ->when($track, fn ($query) => $query->where('track', $track))
                ->when($type, fn ($query) => $query->where('type', $type))
                ->orderBy('sort_order')
                ->get(),
            'track' => $track,
            'type' => $type,
        ]);
    }
}
