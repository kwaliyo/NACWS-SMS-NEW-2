<?php

namespace App\Filament\Resources\CoursesResource\Pages;

use App\Filament\Resources\StudentsResource;
use App\Models\Enrollment;
use Filament\Resources\Pages\Concerns\InteractsWithRecord;
use Filament\Resources\Pages\Page;

class ViewStudentProfile extends Page
{
    use InteractsWithRecord;

    protected static string $resource = StudentsResource::class;

    protected string $view = 'filament.resources.courses-resource.pages.view-student-profile';

    public function mount(int|string $record): void
    {
        $this->record = $this->resolveRecord($record);

        if ($this->record instanceof Enrollment) {
            $this->record = $this->record->loadMissing(['student'])->student;
        }

        $this->record->loadMissing([
            'courseSets.course',
            'enrollments.courseSet.course',
            'results.courseSet.course',
            'results.items.module',
        ]);
    }
}
