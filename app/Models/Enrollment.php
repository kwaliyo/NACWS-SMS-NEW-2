<?php

namespace App\Models;

use App\Enums\EnrollmentStatus;
use Database\Factories\EnrollmentFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\Pivot;

class Enrollment extends Pivot
{
    /** @use HasFactory<EnrollmentFactory> */
    use HasFactory;

    protected $table = 'enrollments';

    public $incrementing = true;

    protected $fillable = [
        'student_id',
        'course_set_id',
        'enrollment_number',
        'status',
        'enrolled_at',
        'uploaded_by',
    ];

    protected function casts(): array
    {
        return [
            'status' => EnrollmentStatus::class,
            'enrolled_at' => 'datetime',
        ];
    }

    public function student(): BelongsTo
    {
        return $this->belongsTo(Student::class);
    }

    public function courseSet(): BelongsTo
    {
        return $this->belongsTo(CourseSet::class);
    }

    public function uploader(): BelongsTo
    {
        return $this->belongsTo(User::class, 'uploaded_by');
    }
}
