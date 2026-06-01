<?php

namespace App\Filament\Resources\CourseSetsResource\Pages;

use App\Filament\Imports\ResultImporter;
use App\Filament\Imports\StudentImporter;
use App\Filament\Resources\CourseSetsResource;
use App\Models\CourseSet;
use Filament\Actions\ImportAction;
use Filament\Resources\Pages\Page;

class ModuleResults extends Page
{
    protected static string $resource = CourseSetsResource::class;

    protected string $view = 'filament.resources.course-sets-resource.pages.module-results';

    public CourseSet $courseSet;

    public array $modules = [];

    public array $studentResults = [];

    public function mount(int|string $record): void
    {
        $this->courseSet = CourseSet::query()
            ->with([
                'course.modules' => fn ($query) => $query->orderBy('sort_order'),
                'results.student',
                'results.items.module',
            ])
            ->findOrFail($record);

        $this->modules = $this->courseSet->course->modules
            ->map(fn ($module) => [
                'id' => $module->id,
                'name' => $module->name,
            ])
            ->all();

        $this->studentResults = $this->courseSet->results->map(fn ($result) => [
            'student_name' => strtoupper(trim(($result->student?->firstname ?? '').' '.($result->student?->surname ?? ''))) ?: 'N/A',
            'student_service_number' => $result->student?->service_number ?? 'N/A',
            'total_score' => $result->total_score,
            'average_score' => $result->average_score,
            'grade' => $result->grade,
            'remark' => $result->remark,
            'published_at' => $result->published_at,
            'module_scores' => $result->items->keyBy('module_id')->map(fn ($item) => $item->score)->all(),
        ])->all();
    }

    protected function getHeaderActions(): array
    {
        return [
            // ImportAction::make('importStudents')->label('Import Students')->importer(StudentImporter::class)->chunkSize(500),
            ImportAction::make('importResults')->label('Import Results')->importer(ResultImporter::class)->chunkSize(300),

        ];
    }
}
