<?php

namespace App\Filament\Resources\CoursesResource\Pages;

use App\Filament\Resources\CourseSetsResource;
use Filament\Actions\Action;
use Filament\Actions\Contracts\HasActions;
use Filament\Actions\CreateAction;
use Filament\Actions\DeleteBulkAction;
use Filament\Resources\Pages\Concerns\InteractsWithRecord;
use Filament\Resources\Pages\Page;
use Filament\Schemas\Contracts\HasSchemas;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Concerns\InteractsWithTable;
use Filament\Tables\Contracts\HasTable;
use Filament\Tables\Table;

class ViewSetsEnrollment extends Page implements HasActions, HasSchemas, HasTable
{
    use InteractsWithRecord;
    use InteractsWithTable;

    protected static string $resource = CourseSetsResource::class;

    protected string $view = 'filament.resources.courses-resource.pages.view-sets-enrollment';

    public function mount(int|string $record): void
    {
        $this->record = $this->resolveRecord($record);
        // DD($this->record);
    }

    public function table(Table $table): Table
    {
        return $table
            ->query($this->record->enrollments()->getQuery())
            ->columns([
                // TextColumn::make('student.service_number')->label('Service No')->searchable(),
                TextColumn::make('student.full_name')->label('Student')->searchable(['students.first_name', 'students.last_name']),
                TextColumn::make('enrollment_number')->toggleable(),
                TextColumn::make('status')->badge(),
                TextColumn::make('enrolled_at')->dateTime(),
            ])
            ->headerActions([CreateAction::make()])
            ->recordActions([
                Action::make('view')
                    ->label('View Student')
                    ->icon('heroicon-o-arrow-top-right-on-square')
                    ->url(fn ($record) => route('filament.admin.curriculum.resources.courses.viewstudentprofile', $record->student_id)),
            ])
            ->toolbarActions([DeleteBulkAction::make()]);
    }
}
