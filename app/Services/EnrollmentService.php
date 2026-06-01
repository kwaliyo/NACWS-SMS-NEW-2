<?php

namespace App\Services;

use App\Enums\EnrollmentStatus;
use App\Models\CourseSet;
use App\Models\Enrollment;
use App\Models\Student;
use Illuminate\Support\Facades\DB;

class EnrollmentService
{
    public function enroll(
        Student $student,
        CourseSet $courseSet,
        ?string $enrollmentNumber = null,
        ?int $uploadedBy = null,
        EnrollmentStatus $status = EnrollmentStatus::Active,
    ): Enrollment {
        return DB::transaction(function () use ($student, $courseSet, $enrollmentNumber, $uploadedBy, $status): Enrollment {
            return Enrollment::query()->firstOrCreate(
                [
                    'student_id' => $student->id,
                    'course_set_id' => $courseSet->id,
                ],
                [
                    'enrollment_number' => $enrollmentNumber,
                    'status' => $status,
                    'enrolled_at' => now(),
                    'uploaded_by' => $uploadedBy,
                ],
            );
        });
    }
}
