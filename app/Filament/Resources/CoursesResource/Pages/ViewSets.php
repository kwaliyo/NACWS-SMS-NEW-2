<?php

namespace App\Filament\Resources\CoursesResource\Pages;

use App\Filament\Resources\CoursesResource;
use Filament\Actions\Action;
use Filament\Actions\Contracts\HasActions;
use Filament\Resources\Pages\Concerns\InteractsWithRecord;
use Filament\Resources\Pages\Page;
use Filament\Schemas\Contracts\HasSchemas;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Concerns\InteractsWithTable;
use Filament\Tables\Contracts\HasTable;
use Filament\Tables\Table;

class ViewSets extends Page implements HasActions, HasSchemas, HasTable
{
    use InteractsWithRecord;
    use InteractsWithTable;

    protected static string $resource = CoursesResource::class;

    protected string $view = 'filament.resources.courses-resource.pages.view-sets';

    public function mount(int|string $record): void
    {
        $this->record = $this->resolveRecord($record);
    }

    public function table(Table $table): Table
    {
        return $table
            ->query($this->record->courseSets()->getQuery())
            ->columns([
                TextColumn::make('code')->label('Set Name'),
                TextColumn::make('created_at')->label('Created')->dateTime(),
            ])->recordActions([
                Action::make('Enrollment')
                    ->label('Student Enrollments')
                    ->icon('heroicon-o-arrow-top-right-on-square')
                    ->url(fn ($record) => route('filament.admin.curriculum.resources.courses.enrollments', $record)),
                Action::make('Results')
                    ->label('View Set Results')
                    ->icon('heroicon-o-chart-bar-square')
                    ->url(fn ($record) => route('filament.admin.curriculum.resources.course-sets.view', $record)),
            ]);
    }
}
