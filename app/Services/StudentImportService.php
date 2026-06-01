<?php

namespace App\Services;

use App\Data\StudentImportRow;
use App\Models\CourseSet;
use App\Models\Student;
use Illuminate\Support\Facades\DB;

class StudentImportService
{
    public function __construct(private readonly EnrollmentService $enrollmentService) {}

    public function import(StudentImportRow $row, CourseSet $courseSet, ?int $uploadedBy = null): Student
    {
        return DB::transaction(function () use ($row, $courseSet, $uploadedBy): Student {
            $student = Student::query()->updateOrCreate(
                ['service_number' => strtoupper(trim($row->serviceNumber))],
                [
                    // Names (new and legacy fields kept in sync)
                    'firstname' => trim($row->firstName),
                    'middlename' => $row->middleName ? trim($row->middleName) : null,
                    'surname' => trim($row->lastName),

                    // Phones
                    'phone_number' => $row->phoneNumber ?? ($row->phone ?? null),

                    // Contact
                    'email' => $row->email ? strtolower(trim($row->email)) : null,
                    'enrollment_number' => trim($row->enrollmentNumber ?? ''),

                    // Personal
                    'sex' => $row->sex ?? null,
                    'date_of_birth' => $this->normalizeDate($row->dateOfBirth),

                    // Military/service
                    'arm_of_service' => $row->armOfService ?? null,
                    'rank' => $row->rank ?? null,
                    'corp' => $row->corp ?? null,
                    'formation' => $row->formation ?? null,
                    'date_of_ec' => $this->normalizeDate($row->dateOfEc),

                    // Details
                    'blood_group' => $row->bloodGroup ?? null,
                    'religion' => $row->religion ?? null,
                    'qualifications' => $row->qualifications ?? null,

                    // Address / bank
                    'address' => $row->address ?? null,
                    'state' => $row->state ?? null,
                    'lga' => $row->lga ?? null,

                    // Next of kin
                    'nok_name' => $row->nokName ?? null,
                    'nok_phone_number' => $row->nokPhoneNumber ?? null,
                    'nok_relationship' => $row->nokRelationship ?? null,
                    'nok_address' => $row->nokAddress ?? null,

                    // Passport
                    'passport' => $row->passport ?? null,
                ],
            );

            $this->enrollmentService->enroll(
                student: $student,
                courseSet: $courseSet,
                enrollmentNumber: $row->enrollmentNumber ? trim($row->enrollmentNumber) : null,
                uploadedBy: $uploadedBy,
            );

            return $student;
        });
    }

    private function normalizeDate(?string $value): string
    {
        if ($value === null) {
            return '';
        }

        $trimmed = trim($value);

        if ($trimmed === '' || strtoupper($trimmed) === 'NIL') {
            return '';
        }

        return $trimmed;
    }
}
