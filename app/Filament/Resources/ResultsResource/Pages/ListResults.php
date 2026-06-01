<?php

namespace App\Filament\Resources\ResultsResource\Pages;

use App\Filament\Resources\ResultsResource;
use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ListRecords;

class ListResults extends ListRecords
{
    protected static string $resource = ResultsResource::class;

    protected function getHeaderActions(): array
    {
        return [CreateAction::make()];
    }
}
