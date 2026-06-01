<?php

namespace App\Filament\Resources\CoursesResource\Pages;

use App\Models\Course;
use BackedEnum;
use Filament\Pages\Page;
use UnitEnum;

class BCCCourseSets extends Page
{
    protected static ?string $navigationLabel = 'BCC';

    protected static UnitEnum|string|null $navigationGroup = 'Courses';

    protected static BackedEnum|string|null $navigationIcon = 'heroicon-o-academic-cap';

    protected static bool $shouldRegisterNavigation = true;

    protected string $view = 'filament.resources.courses-resource.pages.bcc-course-sets';

    public Course $course;

    public function mount(): void
    {
        $this->course = Course::query()
            ->with(['courseSets' => fn ($query) => $query->withCount(['enrollments', 'results'])->orderByDesc('start_date')])
            ->where('code', 'BCC')
            ->firstOrFail();
    }
}
