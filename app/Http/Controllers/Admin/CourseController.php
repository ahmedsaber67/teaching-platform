<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Course;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class CourseController extends Controller
{
    public function index(): View
    {
        return view('admin.courses.index', [
            'courses' => Course::withCount(['lessons', 'plans', 'subscriptions'])
                ->orderBy('sort_order')
                ->paginate(20),
        ]);
    }

    public function create(): View
    {
        return view('admin.courses.create', ['course' => new Course(['is_published' => true])]);
    }

    public function store(Request $request): RedirectResponse
    {
        $course = Course::create($this->validated($request));

        return redirect()
            ->route('admin.courses.edit', $course)
            ->with('status', 'تم إنشاء الكورس.');
    }

    public function edit(Course $course): View
    {
        return view('admin.courses.edit', ['course' => $course]);
    }

    public function update(Request $request, Course $course): RedirectResponse
    {
        $course->update($this->validated($request, $course));

        return redirect()
            ->route('admin.courses.edit', $course)
            ->with('status', 'تم حفظ التعديلات.');
    }

    public function destroy(Course $course): RedirectResponse
    {
        $course->delete();

        return redirect()
            ->route('admin.courses.index')
            ->with('status', 'تم حذف الكورس.');
    }

    /**
     * @return array<string, mixed>
     */
    private function validated(Request $request, ?Course $course = null): array
    {
        $data = $request->validate([
            'title' => ['required', 'string', 'max:190'],
            'slug' => ['required', 'string', 'max:190', 'alpha_dash', Rule::unique('courses', 'slug')->ignore($course?->id)],
            'track' => ['required', Rule::in(array_keys(Course::TRACKS))],
            'level' => ['nullable', 'string', 'max:120'],
            'code' => ['nullable', 'string', 'max:10'],
            'summary' => ['required', 'string', 'max:255'],
            'description' => ['nullable', 'string'],
            'objectives' => ['nullable', 'string'],
            'session_count' => ['nullable', 'integer', 'min:0', 'max:200'],
            'session_minutes' => ['required', 'integer', 'min:15', 'max:300'],
            'status' => ['required', Rule::in([Course::STATUS_AVAILABLE, Course::STATUS_COMING_SOON])],
            'sort_order' => ['nullable', 'integer', 'min:0', 'max:999'],
        ]);

        $data['objectives'] = collect(explode("\n", (string) ($data['objectives'] ?? '')))
            ->map(fn ($line) => trim($line))
            ->filter()
            ->values()
            ->all();

        $data['is_published'] = $request->boolean('is_published');
        $data['session_count'] = $data['session_count'] ?? 0;
        $data['sort_order'] = $data['sort_order'] ?? 0;

        return $data;
    }
}
