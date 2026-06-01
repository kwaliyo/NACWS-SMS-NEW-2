<?php

namespace App\Services;

use App\Data\ResultImportRow;
use App\Models\CourseSet;
use App\Models\Result;
use App\Models\Student;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class ResultImportService
{
    public function __construct(private readonly ResultCalculationService $calculator) {}

    public function import(ResultImportRow $row, CourseSet $courseSet, ?int $createdBy = null): Result
    {
        return DB::transaction(function () use ($row, $courseSet, $createdBy): Result {
            $courseSet->loadMissing('course.modules', 'enrollments.student');

            $student = Student::query()
                ->where('service_number', strtoupper(trim($row->serviceNumber)))
                ->first();

            if (! $student) {
                throw ValidationException::withMessages([
                    'service_number' => "Student [{$row->serviceNumber}] was not found.",
                ]);
            }

            $isEnrolled = $courseSet->enrollments->contains('student_id', $student->id);

            if (! $isEnrolled) {
                throw ValidationException::withMessages([
                    'service_number' => "Student [{$row->serviceNumber}] is not enrolled in {$courseSet->display_name}.",
                ]);
            }

            $modules = $courseSet->course->modules;
            $scores = $modules->mapWithKeys(fn ($module): array => [
                $module->id => $row->scoresByModule[$module->name] ?? $row->scoresByModule[$module->id] ?? null,
            ]);

            $summary = $this->calculator->calculate($scores->values());

            $result = Result::query()->updateOrCreate(
                ['student_id' => $student->id, 'course_set_id' => $courseSet->id],
                [
                    'total_score' => $summary['total'],
                    'average_score' => $summary['average'],
                    'grade' => $summary['grade'],
                    'remark' => $summary['remark'],
                    'published_at' => now(),
                    'created_by' => $createdBy,
                ],
            );

            foreach ($scores as $moduleId => $score) {
                $score = max(0, min(100, (float) $score));

                $result->items()->updateOrCreate(
                    ['module_id' => $moduleId],
                    [
                        'score' => $score,
                        'grade' => $this->calculator->gradeFor($score),
                        'remark' => $this->calculator->remarkFor($score),
                    ],
                );
            }

            return $result->refresh()->load('items.module', 'student', 'courseSet.course');
        });
    }
}
