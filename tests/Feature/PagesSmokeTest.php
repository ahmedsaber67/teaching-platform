<?php

namespace Tests\Feature;

use App\Models\Coupon;
use App\Models\Course;
use App\Models\Material;
use App\Models\Payment;
use App\Models\Plan;
use App\Models\Subscription;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

/**
 * Opens every page in the app once, as a visitor, as a student and as an admin,
 * so a broken Blade template fails the build instead of showing up in production.
 */
class PagesSmokeTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        $this->seed();
    }

    public function test_public_pages_render(): void
    {
        $course = Course::where('slug', 'baccalaureate-part-1')->firstOrFail();
        $preview = $course->lessons()->where('is_free_preview', true)->firstOrFail();
        $paid = $course->lessons()->where('is_free_preview', false)->firstOrFail();

        $pages = [
            '/',
            '/courses',
            '/courses?track=igcse',
            '/courses?track=school',
            '/courses/'.$course->slug,
            '/courses/'.$course->slug.'/lessons/'.$preview->slug,
            '/materials',
            '/materials?type=paper',
            '/materials?track=baccalaureate',
            '/free-class',
            '/about',
            '/contact',
            '/login',
            '/register',
        ];

        foreach ($pages as $page) {
            $response = $this->get($page);
            $this->assertLessThan(500, $response->getStatusCode(), "GET $page returned ".$response->getStatusCode());
        }

        // a paid lesson bounces a visitor back to the course page
        $this->get('/courses/'.$course->slug.'/lessons/'.$paid->slug)
            ->assertRedirect('/courses/'.$course->slug);
    }

    public function test_student_pages_render(): void
    {
        $student = User::factory()->create();
        $plan = Plan::where('billing_type', Plan::BILLING_MONTHLY)->firstOrFail();

        $this->actingAs($student)->get('/dashboard')->assertOk();
        $this->actingAs($student)->get('/checkout/'.$plan->id)->assertOk();

        // a paid lesson opens once the student has an active subscription
        Subscription::create([
            'user_id' => $student->id,
            'course_id' => $plan->course_id,
            'plan_id' => $plan->id,
            'status' => Subscription::STATUS_ACTIVE,
            'starts_at' => now(),
            'ends_at' => now()->addDays(30),
        ]);

        $course = $plan->course;
        $paid = $course->lessons()->where('is_free_preview', false)->firstOrFail();

        $this->actingAs($student)->get('/courses/'.$course->slug.'/lessons/'.$paid->slug)->assertOk();
        $this->actingAs($student)->get('/courses/'.$course->slug)->assertOk();
        $this->actingAs($student)->get('/admin')->assertForbidden();
    }

    public function test_admin_pages_render(): void
    {
        $admin = User::factory()->admin()->create();
        $course = Course::where('slug', 'baccalaureate-part-1')->firstOrFail();
        $lesson = $course->lessons()->firstOrFail();
        $plan = $course->plans()->firstOrFail();
        $material = $course->materials()->firstOrFail();
        $coupon = Coupon::firstOrFail();

        $payment = Payment::create([
            'user_id' => $admin->id,
            'plan_id' => $plan->id,
            'gateway' => Payment::GATEWAY_MANUAL,
            'amount_cents' => $plan->price_cents,
            'currency' => 'EGP',
            'status' => Payment::STATUS_PENDING,
        ]);

        $pages = [
            '/admin',
            '/admin/courses',
            '/admin/courses/create',
            '/admin/courses/'.$course->slug.'/edit',
            '/admin/courses/'.$course->slug.'/lessons',
            '/admin/courses/'.$course->slug.'/lessons/create',
            '/admin/courses/'.$course->slug.'/lessons/'.$lesson->id.'/edit',
            '/admin/courses/'.$course->slug.'/plans',
            '/admin/courses/'.$course->slug.'/plans/create',
            '/admin/courses/'.$course->slug.'/plans/'.$plan->id.'/edit',
            '/admin/courses/'.$course->slug.'/materials',
            '/admin/courses/'.$course->slug.'/materials/create',
            '/admin/courses/'.$course->slug.'/materials/'.$material->id.'/edit',
            '/admin/coupons',
            '/admin/coupons/create',
            '/admin/coupons/'.$coupon->id.'/edit',
            '/admin/payments',
            '/admin/leads',
        ];

        foreach ($pages as $page) {
            $response = $this->actingAs($admin)->get($page);
            $this->assertSame(200, $response->getStatusCode(), "GET $page returned ".$response->getStatusCode());
        }

        // manual payment activation turns a pending payment into access
        $this->actingAs($admin)
            ->post('/admin/payments/'.$payment->id.'/paid')
            ->assertRedirect();

        $this->assertSame(Payment::STATUS_PAID, $payment->fresh()->status);
        $this->assertTrue($admin->fresh()->hasAccessTo($course));
    }

    public function test_creating_a_course_from_the_admin_panel(): void
    {
        $admin = User::factory()->admin()->create();

        $this->actingAs($admin)->post('/admin/courses', [
            'title' => 'كورس تجريبي',
            'slug' => 'test-course',
            'track' => 'school',
            'summary' => 'وصف قصير',
            'description' => 'وصف كامل',
            'objectives' => "هدف أول\nهدف تاني",
            'session_count' => 8,
            'session_minutes' => 60,
            'status' => 'coming-soon',
            'sort_order' => 9,
            'is_published' => 1,
        ])->assertRedirect();

        $course = Course::where('slug', 'test-course')->firstOrFail();
        $this->assertSame(['هدف أول', 'هدف تاني'], $course->objectives);
        $this->assertTrue($course->is_published);
    }
}
