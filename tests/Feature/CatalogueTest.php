<?php

namespace Tests\Feature;

use App\Models\Course;
use App\Models\Lesson;
use App\Models\Plan;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class CatalogueTest extends TestCase
{
    use RefreshDatabase;

    public function test_home_page_loads(): void
    {
        $this->get('/')->assertOk();
    }

    public function test_course_catalogue_filters_by_track(): void
    {
        Course::factory()->create(['slug' => 'bac', 'track' => 'baccalaureate']);
        Course::factory()->create(['slug' => 'ig', 'track' => 'igcse']);

        $this->get('/courses?track=igcse')->assertOk();
    }

    public function test_course_page_shows_curriculum_and_price(): void
    {
        $course = Course::factory()->create(['slug' => 'baccalaureate-part-1']);
        Lesson::factory()->create([
            'course_id' => $course->id,
            'slug' => 'how-ai-works',
            'title' => 'How AI Works',
        ]);
        Plan::create([
            'course_id' => $course->id,
            'name' => 'شهري',
            'billing_type' => Plan::BILLING_MONTHLY,
            'price_cents' => 50000,
            'currency' => 'EGP',
            'duration_days' => 30,
            'is_active' => true,
        ]);

        $this->get('/courses/baccalaureate-part-1')
            ->assertOk()
            ->assertSee('How AI Works')
            ->assertSee('500');
    }

    public function test_guest_is_sent_back_from_a_paid_lesson(): void
    {
        $course = Course::factory()->create(['slug' => 'baccalaureate-part-1']);
        Lesson::factory()->create([
            'course_id' => $course->id,
            'slug' => 'how-ai-works',
            'is_free_preview' => false,
        ]);

        $this->get('/courses/baccalaureate-part-1/lessons/how-ai-works')
            ->assertRedirect('/courses/baccalaureate-part-1');
    }

    public function test_free_class_form_stores_a_lead(): void
    {
        $this->post('/free-class', [
            'name' => 'أحمد صابر',
            'phone' => '01012345678',
            'track' => 'IGCSE ICT',
            'grade' => 'الصف التاسع',
        ])->assertRedirect('/free-class');

        $this->assertDatabaseHas('leads', ['phone' => '01012345678', 'kind' => 'free-class']);
    }
}
