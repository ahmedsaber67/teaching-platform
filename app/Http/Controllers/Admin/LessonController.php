<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Course;
use App\Models\Lesson;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\View\View;

class LessonController extends Controller
{
    public function index(Course $course): View
    {
        return view('admin.lessons.index', [
            'course' => $course,
            'lessons' => $course->lessons()->get(),
        ]);
    }

    public function create(Course $course): View
    {
        return view('admin.lessons.create', [
            'course' => $course,
            'lesson' => new Lesson(['is_published' => true, 'sort_order' => $course->lessons()->count() + 1]),
        ]);
    }

    public function store(Request $request, Course $course): RedirectResponse
    {
        $course->lessons()->create($this->validated($request));

        return redirect()
            ->route('admin.courses.lessons.index', $course)
            ->with('status', 'تم إضافة الحصة.');
    }

    public function edit(Course $course, string $lesson): View
    {
        return view('admin.lessons.edit', [
            'course' => $course,
            'lesson' => $this->resolve($course, $lesson),
        ]);
    }

    public function update(Request $request, Course $course, string $lesson): RedirectResponse
    {
        $this->resolve($course, $lesson)->update($this->validated($request));

        return redirect()
            ->route('admin.courses.lessons.index', $course)
            ->with('status', 'تم حفظ الحصة.');
    }

    public function destroy(Course $course, string $lesson): RedirectResponse
    {
        $this->resolve($course, $lesson)->delete();

        return redirect()
            ->route('admin.courses.lessons.index', $course)
            ->with('status', 'تم حذف الحصة.');
    }

    private function resolve(Course $course, string $lesson): Lesson
    {
        return $course->lessons()->whereKey($lesson)->firstOrFail();
    }

    /**
     * @return array<string, mixed>
     */
    private function validated(Request $request): array
    {
        $data = $request->validate([
            'code' => ['nullable', 'string', 'max:20'],
            'title' => ['required', 'string', 'max:190'],
            'slug' => ['nullable', 'string', 'max:190', 'alpha_dash'],
            'summary' => ['nullable', 'string'],
            'video_url' => ['nullable', 'string', 'max:255'],
            'duration_minutes' => ['nullable', 'integer', 'min:1', 'max:600'],
            'sort_order' => ['nullable', 'integer', 'min:0', 'max:999'],
        ]);

        $data['slug'] = $data['slug'] ?: Str::slug($data['title']) ?: 'lesson-'.Str::lower(Str::random(6));
        $data['is_free_preview'] = $request->boolean('is_free_preview');
        $data['is_published'] = $request->boolean('is_published');
        $data['sort_order'] = $data['sort_order'] ?? 0;

        return $data;
    }
}
