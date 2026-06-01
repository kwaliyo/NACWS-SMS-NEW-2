<?php

namespace App\Filament\Pages;

use App\Models\Course;
use App\Models\CourseSet;
use BackedEnum;
use Filament\Pages\Page;
use Illuminate\Pagination\LengthAwarePaginator;
use Livewire\WithPagination;
use UnitEnum;

class IC3CourseSets extends Page
{
    use WithPagination;

    protected static ?string $navigationLabel = 'IC3';

    protected static UnitEnum|string|null $navigationGroup = 'Sets';

    protected static BackedEnum|string|null $navigationIcon = 'heroicon-o-academic-cap';

    protected static bool $shouldRegisterNavigation = true;

    protected string $view = 'filament.resources.courses-resource.pages.ic3-course-sets';

    public Course $course;

    public int $perPage = 9;

    public int $totalCourseSets = 0;

    public int $totalEnrollments = 0;

    public int $totalResults = 0;

    public function mount(): void
    {
        $this->course = Course::query()
            ->where('code', 'IC3')
            ->firstOrFail();

        $this->totalCourseSets = CourseSet::query()
            ->where('course_id', $this->course->id)
            ->count();

        $this->totalEnrollments = CourseSet::query()
            ->where('course_id', $this->course->id)
            ->withCount('enrollments')
            ->get()
            ->sum('enrollments_count');

        $this->totalResults = CourseSet::query()
            ->where('course_id', $this->course->id)
            ->withCount('results')
            ->get()
            ->sum('results_count');
    }

    public function getCourseSetsProperty(): LengthAwarePaginator
    {
        return CourseSet::query()
            ->where('course_id', $this->course->id)
            ->with(['results'])
            ->withCount(['enrollments', 'results'])
            ->orderByDesc('start_date')
            ->paginate($this->perPage)
            ->withPath(url()->current());
    }

    protected function getViewData(): array
    {
        return [
            'courseSets' => $this->courseSets,
        ];
    }
}
