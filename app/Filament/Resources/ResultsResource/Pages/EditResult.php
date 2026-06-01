<?php

namespace App\Filament\Resources\ResultsResource\Pages;

use App\Filament\Resources\ResultsResource;
use Filament\Actions\DeleteAction;
use Filament\Resources\Pages\EditRecord;

class EditResult extends EditRecord
{
    protected static string $resource = ResultsResource::class;

    protected function getHeaderActions(): array
    {
        return [DeleteAction::make()];
    }
}
