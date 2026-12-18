<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Course;
use App\Models\Plan;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class PlanController extends Controller
{
    public function index(Course $course): View
    {
        return view('admin.plans.index', [
            'course' => $course,
            'plans' => $course->plans()->get(),
        ]);
    }

    public function create(Course $course): View
    {
        return view('admin.plans.create', [
            'course' => $course,
            'plan' => new Plan(['currency' => 'EGP', 'is_active' => true, 'billing_type' => Plan::BILLING_MONTHLY]),
        ]);
    }

    public function store(Request $request, Course $course): RedirectResponse
    {
        $course->plans()->create($this->validated($request));

        return redirect()
            ->route('admin.courses.plans.index', $course)
            ->with('status', 'تم إضافة الباقة.');
    }

    public function edit(Course $course, Plan $plan): View
    {
        abort_unless($plan->course_id === $course->id, 404);

        return view('admin.plans.edit', [
            'course' => $course,
            'plan' => $plan,
        ]);
    }

    public function update(Request $request, Course $course, Plan $plan): RedirectResponse
    {
        abort_unless($plan->course_id === $course->id, 404);

        $plan->update($this->validated($request));

        return redirect()
            ->route('admin.courses.plans.index', $course)
            ->with('status', 'تم حفظ الباقة.');
    }

    public function destroy(Course $course, Plan $plan): RedirectResponse
    {
        abort_unless($plan->course_id === $course->id, 404);

        $plan->delete();

        return redirect()
            ->route('admin.courses.plans.index', $course)
            ->with('status', 'تم حذف الباقة.');
    }

    /**
     * @return array<string, mixed>
     */
    private function validated(Request $request): array
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:120'],
            'billing_type' => ['required', Rule::in([Plan::BILLING_MONTHLY, Plan::BILLING_LIFETIME])],
            'price' => ['required', 'numeric', 'min:0', 'max:1000000'],
            'duration_days' => ['nullable', 'integer', 'min:1', 'max:3650'],
            'sort_order' => ['nullable', 'integer', 'min:0', 'max:999'],
        ]);

        return [
            'name' => $data['name'],
            'billing_type' => $data['billing_type'],
            'price_cents' => (int) round($data['price'] * 100),
            'currency' => 'EGP',
            'duration_days' => $data['billing_type'] === Plan::BILLING_MONTHLY ? ($data['duration_days'] ?? 30) : null,
            'is_active' => $request->boolean('is_active'),
            'sort_order' => $data['sort_order'] ?? 0,
        ];
    }
}
