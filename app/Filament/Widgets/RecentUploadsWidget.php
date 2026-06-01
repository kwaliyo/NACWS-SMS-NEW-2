<?php

namespace App\Filament\Widgets;

use Filament\Actions\Imports\Models\Import;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;
use Filament\Widgets\TableWidget;
use Illuminate\Database\Eloquent\Builder;

class RecentUploadsWidget extends TableWidget
{
    protected static ?string $heading = 'Recent Uploads';

    protected int|string|array $columnSpan = 'full';

    protected function getTableQuery(): Builder
    {
        return Import::query()->latest()->limit(10);
    }

    public function table(Table $table): Table
    {
        return $table
            ->query($this->getTableQuery())
            ->columns([
                TextColumn::make('file_name')->label('File')->searchable(),
                TextColumn::make('importer')->formatStateUsing(fn (string $state): string => class_basename($state)),
                TextColumn::make('successful_rows')->label('Successful'),
                TextColumn::make('total_rows')->label('Total'),
                TextColumn::make('completed_at')->dateTime()->placeholder('Queued'),
            ]);
    }
}
