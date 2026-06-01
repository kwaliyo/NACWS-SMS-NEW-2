<?php

namespace App\Filament\Resources\CourseSetsResource\RelationManagers;

use Filament\Actions\DeleteAction;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Resources\RelationManagers\RelationManager;
use Filament\Schemas\Schema;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;

class ResultsRelationManager extends RelationManager
{
    protected static string $relationship = 'results';

    public function form(Schema $schema): Schema
    {
        return $schema->components([]);
    }

    public function table(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('student.service_number')->label('Service No')->searchable(),
                TextColumn::make('student.full_name')->label('Student'),
                TextColumn::make('total_score')->numeric(2),
                TextColumn::make('average_score')->numeric(2)->sortable(),
                TextColumn::make('grade')->badge(),
                TextColumn::make('remark')->badge(),
            ])
            ->recordActions([EditAction::make(), DeleteAction::make()])
            ->toolbarActions([DeleteBulkAction::make()]);
    }
}
