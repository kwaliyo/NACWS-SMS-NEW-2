<?php

namespace App\Filament\Resources\ModulesResource\Pages;

use App\Filament\Resources\ModulesResource;
use Filament\Actions\EditAction;
use Filament\Resources\Pages\ViewRecord;

class ViewModule extends ViewRecord
{
    protected static string $resource = ModulesResource::class;

    protected function getHeaderActions(): array
    {
        return [EditAction::make()];
    }
}
