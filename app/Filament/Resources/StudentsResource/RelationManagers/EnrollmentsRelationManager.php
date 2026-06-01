<?php

namespace App\Filament\Resources\StudentsResource\RelationManagers;

use Filament\Resources\RelationManagers\RelationManager;
use Filament\Schemas\Schema;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;

class EnrollmentsRelationManager extends RelationManager
{
    protected static string $relationship = 'enrollments';

    public function form(Schema $schema): Schema
    {
        return $schema->components([]);
    }

    public function table(Table $table): Table
    {
        return $table->columns([
            TextColumn::make('courseSet.display_name')->label('Course Set'),
            TextColumn::make('enrollment_number'),
            TextColumn::make('status')->badge(),
            TextColumn::make('enrolled_at')->dateTime(),
        ]);
    }
}
