<?php

namespace App\Filament\Resources\ResultsResource\RelationManagers;

use Filament\Resources\RelationManagers\RelationManager;
use Filament\Schemas\Schema;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;

class ItemsRelationManager extends RelationManager
{
    protected static string $relationship = 'items';

    public function form(Schema $schema): Schema
    {
        return $schema->components([]);
    }

    public function table(Table $table): Table
    {
        return $table->columns([
            TextColumn::make('module.name')->label('Module'),
            TextColumn::make('score')->numeric(2),
            TextColumn::make('grade')->badge(),
            TextColumn::make('remark')->badge(),
        ]);
    }
}
