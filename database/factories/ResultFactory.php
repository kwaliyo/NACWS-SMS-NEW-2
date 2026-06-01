<?php

namespace Database\Factories;

use App\Models\CourseSet;
use App\Models\Result;
use App\Models\Student;
use Illuminate\Database\Eloquent\Factories\Factory;

/** @extends Factory<Result> */
class ResultFactory extends Factory
{
    protected $model = Result::class;

    public function definition(): array
    {
        $average = $this->faker->randomFloat(2, 35, 95);

        return [
            'student_id' => Student::factory(),
            'course_set_id' => CourseSet::factory(),
            'total_score' => $average * 3,
            'average_score' => $average,
            'grade' => $average >= 70 ? 'A' : ($average >= 60 ? 'B' : ($average >= 50 ? 'C' : ($average >= 40 ? 'E' : 'F'))),
            'remark' => $average >= 40 ? 'Pass' : 'Fail',
            'published_at' => now(),
        ];
    }
}
