<?php

namespace App\Filament\Resources\ResultsResource\Pages;

use App\Models\Course;
use BackedEnum;
use Filament\Pages\Page;
use UnitEnum;

class IC2Results extends Page
{
    protected static ?string $navigationLabel = 'IC2';

    protected static UnitEnum|string|null $navigationGroup = 'Results';

    protected static BackedEnum|string|null $navigationIcon = 'heroicon-o-chart-bar-square';

    protected static bool $shouldRegisterNavigation = false;

    protected string $view = 'filament.resources.results-resource.pages.ic2-results';

    public Course $course;

    public array $courseSetCards = [];

    public int $resultsCount = 0;

    public string $averageScore = 'N/A';

    public string $passRate = 'N/A';

    public function mount(): void
    {
        $this->course = Course::query()
            ->with(['courseSets' => fn ($query) => $query->with(['results'])->withCount('results')->orderByDesc('start_date')])
            ->where('code', 'IC2')
            ->firstOrFail();

        $allResults = $this->course->courseSets->flatMap(fn ($set) => $set->results);
        $this->resultsCount = $allResults->count();

        if ($this->resultsCount > 0) {
            $this->averageScore = number_format($allResults->avg('average_score'), 2);
            $passCount = $allResults->filter(fn ($result) => strcasecmp($result->remark, 'pass') === 0)->count();
            $this->passRate = round($passCount / $this->resultsCount * 100).'%';
        }

        $this->courseSetCards = $this->course->courseSets->map(fn ($set) => [
            'display_name' => $set->display_name,
            'results_count' => $set->results_count,
            'average_score' => $set->results->count() ? number_format($set->results->avg('average_score'), 2) : 'N/A',
            'pass_rate' => $set->results->count()
                ? round($set->results->filter(fn ($result) => strcasecmp($result->remark, 'pass') === 0)->count() / $set->results->count() * 100).'%'
                : 'N/A',
            'latest_published' => $set->results->max('published_at'),
            'status' => $set->status?->value ?? 'N/A',
            'start_date' => $set->start_date,
            'end_date' => $set->end_date,
            'enrollment_url' => route('filament.admin.curriculum.resources.courses.enrollments', $set->id),
            'details_url' => route('filament.admin.curriculum.resources.course-sets.view', $set->id),
        ])->all();
    }
}
