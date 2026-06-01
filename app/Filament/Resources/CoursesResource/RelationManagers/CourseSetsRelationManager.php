<?php

namespace App\Filament\Resources\CoursesResource\RelationManagers;

use App\Enums\CourseSetStatus;
use App\Filament\Resources\CourseSetsResource;
use Filament\Actions\Action;
use Filament\Actions\CreateAction;
use Filament\Actions\DeleteAction;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Forms\Components\DatePicker;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Resources\RelationManagers\RelationManager;
use Filament\Schemas\Schema;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;

class CourseSetsRelationManager extends RelationManager
{
    protected static string $relationship = 'courseSets';

    public function form(Schema $schema): Schema
    {
        return $schema->components([
            TextInput::make('code')->required()->maxLength(20),
            DatePicker::make('start_date'),
            DatePicker::make('end_date')->afterOrEqual('start_date'),
            Select::make('status')
                ->options(collect(CourseSetStatus::cases())->mapWithKeys(fn ($case): array => [$case->value => ucfirst($case->value)]))
                ->default(CourseSetStatus::Planned->value)
                ->required(),
        ]);
    }

    public function table(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('display_name')->label('Course Set')->sortable(['code']),
                TextColumn::make('status')->badge(),
                TextColumn::make('start_date')->date(),
                TextColumn::make('end_date')->date(),
            ])
            ->headerActions([CreateAction::make()])
            ->recordActions([
                Action::make('open')
                    ->label('Open')
                    ->icon('heroicon-o-arrow-top-right-on-square')
                    ->url(fn ($record) => CourseSetsResource::getUrl('view', [
                        'record' => $record,
                    ])),
                EditAction::make(),
                DeleteAction::make()])
            ->toolbarActions([DeleteBulkAction::make()]);
    }
}
