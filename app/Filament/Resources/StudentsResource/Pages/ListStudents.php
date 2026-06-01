<?php

namespace App\Filament\Resources\StudentsResource\Pages;

use App\Filament\Resources\StudentsResource;
use App\Models\Course;
use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ListRecords;
use Filament\Schemas\Components\Tabs\Tab;
use Illuminate\Database\Eloquent\Builder;

class ListStudents extends ListRecords
{
    protected static string $resource = StudentsResource::class;

    // protected function getHeaderActions(): array
    // {
    //     return [CreateAction::make()];
    // }

    /**
     * @return array<string, Tab>
     */
    public function getTabs(): array
    {
        $tabs = [
            Tab::make('All')->label('All'),
        ];

        foreach (Course::query()->orderBy('code')->get() as $course) {
            $tabs[] = Tab::make($course->code)
                ->label($course->code)
                ->query(fn (Builder $query): Builder => $query->whereHas('courseSets', fn (Builder $query): Builder => $query->whereHas('course', fn (Builder $query): Builder => $query->where('code', $course->code)
                )
                )
                );
        }

        return $tabs;
    }
}
