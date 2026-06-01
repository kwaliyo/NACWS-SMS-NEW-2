<?php

namespace Database\Factories;

use App\Enums\CourseSetStatus;
use App\Models\Course;
use App\Models\CourseSet;
use Illuminate\Database\Eloquent\Factories\Factory;

/** @extends Factory<CourseSet> */
class CourseSetFactory extends Factory
{
    protected $model = CourseSet::class;

    public function definition(): array
    {
        $start = $this->faker->dateTimeBetween('-1 month', '+2 months');

        return [
            'course_id' => Course::factory(),
            'code' => $this->faker->unique()->bothify('##/##'),
            'start_date' => $start,
            'end_date' => (clone $start)->modify('+12 weeks'),
            'status' => CourseSetStatus::Active,
        ];
    }
}
