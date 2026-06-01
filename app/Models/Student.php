<?php

namespace App\Models;

use Database\Factories\StudentFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Student extends Model
{
    /** @use HasFactory<StudentFactory> */
    use HasFactory;

    protected $fillable = [
        'service_number', 'enrollment_number', 'phone', 'email',
        'firstname', 'middlename', 'surname', 'sex', 'date_of_birth',
        'arm_of_service', 'rank', 'corp', 'formation', 'date_of_ec',
        'phone_number', 'address', 'state', 'lga',
        'blood_group', 'religion', 'qualifications',
        'bank_name', 'bank_account_number',
        'nok_name', 'nok_phone_number', 'nok_relationship', 'nok_address',
        'passport',
    ];

    protected $casts = [
    ];

    protected $appends = [
        'full_name',
    ];

    public function enrollments(): HasMany
    {
        return $this->hasMany(Enrollment::class);
    }

    public function results(): HasMany
    {
        return $this->hasMany(Result::class);
    }

    // public function certificates(): HasMany
    // {
    //     return $this->hasMany(Certificate::class);
    // }

    public function courseSets(): BelongsToMany
    {
        return $this->belongsToMany(CourseSet::class, 'enrollments')
            ->using(Enrollment::class)
            ->withPivot(['id', 'enrollment_number', 'status', 'enrolled_at', 'uploaded_by'])
            ->withTimestamps();
    }

    public function getFullNameAttribute(): string
    {
        // Try new structure first (firstname, middlename, surname)
        if ($this->firstname || $this->surname) {
            $parts = array_filter([
                $this->rank,
                $this->firstname,
                $this->middlename,
                $this->surname,
                $this->service_number ? "({$this->service_number})" : null,
            ]);

            return trim(implode(' ', $parts)) ?: 'N/A';
        }

        // Fallback to legacy structure (first_name, last_name)
        return strtoupper(trim(($this->first_name ?? '').' '.($this->last_name ?? ''))) ?: 'N/A';
    }
}
