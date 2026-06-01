<?php

namespace App\Filament\Resources\ModulesResource\Pages;

use App\Filament\Resources\ModulesResource;
use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ListRecords;

class ListModules extends ListRecords
{
    protected static string $resource = ModulesResource::class;

    protected function getHeaderActions(): array
    {
        return [CreateAction::make()];
    }
}
