<?php

namespace App\Filament\Resources\StudentsResource\RelationManagers;

use App\Filament\Resources\ResultsResource;
use Filament\Actions\Action;
use Filament\Actions\DeleteAction;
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
        return $table->columns([
            TextColumn::make('courseSet.display_name')->label('Course Set'),
            TextColumn::make('total_score')->numeric(2),
            TextColumn::make('average_score')->numeric(2),
            TextColumn::make('grade')->badge(),
            TextColumn::make('remark')->badge(),
        ])->recordActions([
            Action::make('open')
                ->label('Open')
                ->icon('heroicon-o-arrow-top-right-on-square')
                ->url(fn ($record) => ResultsResource::getUrl('view', [
                    'record' => $record,
                ])),
            EditAction::make(),
            DeleteAction::make()]);
    }
}
