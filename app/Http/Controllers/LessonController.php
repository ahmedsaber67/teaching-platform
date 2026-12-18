<?php

namespace App\Http\Controllers;

use App\Models\Course;
use App\Models\Lesson;
use Illuminate\Http\Request;
use Illuminate\View\View;
use Symfony\Component\HttpFoundation\RedirectResponse;

class LessonController extends Controller
{
    public function show(Request $request, Course $course, string $lesson): View|RedirectResponse
    {
        $model = $course->lessons()
            ->where('slug', $lesson)
            ->where('is_published', true)
            ->firstOrFail();

        $user = $request->user();
        $hasAccess = $user && $user->hasAccessTo($course);

        if (! $model->isPreview() && ! $hasAccess) {
            return redirect()
                ->route('courses.show', $course)
                ->with('status', 'الدرس ده للمشتركين. اشترك في الكورس عشان تفتحه.');
        }

        return view('lessons.show', [
            'course' => $course,
            'lesson' => $model->load('materials'),
            'hasAccess' => $hasAccess,
        ]);
    }
}
