<?php

namespace App\Filament\Resources\CoursesResource\Pages;

use App\Models\Course;
use BackedEnum;
use Filament\Pages\Page;
use UnitEnum;

class IC2CourseSets extends Page
{
    protected static ?string $navigationLabel = 'IC2';

    protected static UnitEnum|string|null $navigationGroup = 'Courses';

    protected static BackedEnum|string|null $navigationIcon = 'heroicon-o-academic-cap';

    protected static bool $shouldRegisterNavigation = true;

    protected string $view = 'filament.resources.courses-resource.pages.ic2-course-sets';

    public Course $course;

    public function mount(): void
    {
        $this->course = Course::query()
            ->with(['courseSets' => fn ($query) => $query->withCount(['enrollments', 'results'])->orderByDesc('start_date')])
            ->where('code', 'IC2')
            ->firstOrFail();
    }
}
