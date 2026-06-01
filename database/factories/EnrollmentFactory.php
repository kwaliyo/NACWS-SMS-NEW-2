<?php

namespace Database\Factories;

use App\Enums\EnrollmentStatus;
use App\Models\CourseSet;
use App\Models\Enrollment;
use App\Models\Student;
use Illuminate\Database\Eloquent\Factories\Factory;

/** @extends Factory<Enrollment> */
class EnrollmentFactory extends Factory
{
    protected $model = Enrollment::class;

    public function definition(): array
    {
        return [
            'student_id' => Student::factory(),
            'course_set_id' => CourseSet::factory(),
            'enrollment_number' => strtoupper($this->faker->unique()->bothify('ENR-####')),
            'status' => EnrollmentStatus::Active,
            'enrolled_at' => now(),
        ];
    }
}
