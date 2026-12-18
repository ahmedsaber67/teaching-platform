<?php

namespace App\Http\Controllers;

use App\Models\Course;
use Illuminate\Http\Request;
use Illuminate\View\View;

class CourseController extends Controller
{
    public function index(Request $request): View
    {
        $track = $request->query('track');
        $track = array_key_exists((string) $track, Course::TRACKS) ? $track : null;

        return view('courses.index', [
            'courses' => Course::query()
                ->published()
                ->track($track)
                ->with(['plans', 'lessons'])
                ->orderBy('sort_order')
                ->get(),
            'track' => $track,
        ]);
    }

    public function show(Course $course): View
    {
        abort_unless($course->is_published, 404);

        $course->load([
            'lessons' => fn ($query) => $query->published(),
            'materials',
            'plans' => fn ($query) => $query->where('is_active', true),
        ]);

        return view('courses.show', [
            'course' => $course,
            'hasAccess' => auth()->check() && auth()->user()->hasAccessTo($course),
            'preview' => $course->lessons->firstWhere('is_free_preview', true),
        ]);
    }
}
