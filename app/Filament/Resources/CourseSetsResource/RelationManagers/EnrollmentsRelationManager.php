<?php

namespace App\Filament\Resources\CourseSetsResource\RelationManagers;

use App\Enums\EnrollmentStatus;
use Filament\Actions\CreateAction;
use Filament\Actions\DeleteAction;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Forms\Components\DateTimePicker;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Resources\RelationManagers\RelationManager;
use Filament\Schemas\Schema;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;

class EnrollmentsRelationManager extends RelationManager
{
    protected static string $relationship = 'enrollments';

    public function form(Schema $schema): Schema
    {
        return $schema->components([
            Select::make('student_id')->relationship('student', 'service_number')->required()->searchable()->preload(),
            TextInput::make('enrollment_number')->maxLength(80),
            Select::make('status')
                ->options(collect(EnrollmentStatus::cases())->mapWithKeys(fn ($case): array => [$case->value => ucfirst($case->value)]))
                ->default(EnrollmentStatus::Active->value)
                ->required(),
            DateTimePicker::make('enrolled_at')->default(now()),
        ]);
    }

    public function table(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('student.service_number')->label('Service No')->searchable(),
                TextColumn::make('student.full_name')->label('Student')->searchable(['students.first_name', 'students.last_name']),
                TextColumn::make('enrollment_number')->toggleable(),
                TextColumn::make('status')->badge(),
                TextColumn::make('enrolled_at')->dateTime(),
            ])
            ->headerActions([CreateAction::make()])
            ->recordActions([EditAction::make(), DeleteAction::make()])
            ->toolbarActions([DeleteBulkAction::make()]);
    }
}
