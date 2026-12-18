<?php

namespace Database\Factories;

use App\Models\Course;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

/**
 * @extends Factory<Course>
 */
class CourseFactory extends Factory
{
    protected $model = Course::class;

    public function definition(): array
    {
        $title = fake()->unique()->sentence(3);

        return [
            'title' => $title,
            'slug' => Str::slug($title).'-'.Str::lower(Str::random(4)),
            'track' => 'baccalaureate',
            'level' => 'تانية بكالوريا',
            'code' => 'BAC',
            'summary' => fake()->sentence(12),
            'description' => fake()->paragraph(),
            'objectives' => [fake()->sentence(8), fake()->sentence(8)],
            'session_count' => 14,
            'session_minutes' => 70,
            'status' => Course::STATUS_AVAILABLE,
            'is_published' => true,
            'sort_order' => 0,
        ];
    }
}
