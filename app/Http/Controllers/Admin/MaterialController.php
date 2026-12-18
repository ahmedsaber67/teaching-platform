<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Course;
use App\Models\Material;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class MaterialController extends Controller
{
    public function index(Course $course): View
    {
        return view('admin.materials.index', [
            'course' => $course,
            'materials' => $course->materials()->get(),
        ]);
    }

    public function create(Course $course): View
    {
        return view('admin.materials.create', [
            'course' => $course,
            'material' => new Material(['is_public' => false]),
        ]);
    }

    public function store(Request $request, Course $course): RedirectResponse
    {
        $course->materials()->create($this->validated($request));

        return redirect()
            ->route('admin.courses.materials.index', $course)
            ->with('status', 'تم إضافة الملف.');
    }

    public function edit(Course $course, Material $material): View
    {
        abort_unless($material->course_id === $course->id, 404);

        return view('admin.materials.edit', [
            'course' => $course,
            'material' => $material,
        ]);
    }

    public function update(Request $request, Course $course, Material $material): RedirectResponse
    {
        abort_unless($material->course_id === $course->id, 404);

        $material->update($this->validated($request));

        return redirect()
            ->route('admin.courses.materials.index', $course)
            ->with('status', 'تم حفظ الملف.');
    }

    public function destroy(Course $course, Material $material): RedirectResponse
    {
        abort_unless($material->course_id === $course->id, 404);

        $material->delete();

        return redirect()
            ->route('admin.courses.materials.index', $course)
            ->with('status', 'تم حذف الملف.');
    }

    /**
     * @return array<string, mixed>
     */
    private function validated(Request $request): array
    {
        $data = $request->validate([
            'title' => ['required', 'string', 'max:190'],
            'type' => ['required', Rule::in(array_keys(Material::TYPES))],
            'track' => ['nullable', 'string', 'max:20'],
            'exam_session' => ['nullable', 'string', 'max:40'],
            'paper' => ['nullable', 'string', 'max:40'],
            'size_label' => ['nullable', 'string', 'max:20'],
            'file_path' => ['nullable', 'string', 'max:255'],
            'sort_order' => ['nullable', 'integer', 'min:0', 'max:999'],
        ]);

        $data['is_public'] = $request->boolean('is_public');
        $data['sort_order'] = $data['sort_order'] ?? 0;

        return $data;
    }
}
