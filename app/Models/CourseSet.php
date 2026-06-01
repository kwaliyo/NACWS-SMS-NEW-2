<?php

namespace App\Models;

use App\Enums\CourseSetStatus;
use Database\Factories\CourseSetFactory;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;

class CourseSet extends Model
{
    /** @use HasFactory<CourseSetFactory> */
    use HasFactory;

    protected $fillable = ['course_id', 'code', 'start_date', 'end_date', 'status'];

    protected function casts(): array
    {
        return [
            'start_date' => 'date',
            'end_date' => 'date',
            'status' => CourseSetStatus::class,
        ];
    }

    public function course(): BelongsTo
    {
        return $this->belongsTo(Course::class);
    }

    public function enrollments(): HasMany
    {
        return $this->hasMany(Enrollment::class);
    }

    public function results(): HasMany
    {
        return $this->hasMany(Result::class);
    }

    public function certificates(): HasMany
    {
        return $this->hasMany(Certificate::class);
    }

    public function students(): BelongsToMany
    {
        return $this->belongsToMany(Student::class, 'enrollments')
            ->using(Enrollment::class)
            ->withPivot(['id', 'enrollment_number', 'status', 'enrolled_at', 'uploaded_by'])
            ->withTimestamps();
    }

    public function scopeWithDisplay(Builder $query): Builder
    {
        return $query->with('course:id,code');
    }

    public function getDisplayNameAttribute(): string
    {
        return trim(($this->course?->code ?? 'Course') . ' ' . $this->code);
    }
}
