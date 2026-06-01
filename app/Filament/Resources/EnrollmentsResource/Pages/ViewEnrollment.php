<?php

namespace App\Filament\Resources\EnrollmentsResource\Pages;

use App\Filament\Resources\EnrollmentsResource;
use Filament\Actions\EditAction;
use Filament\Resources\Pages\ViewRecord;

class ViewEnrollment extends ViewRecord
{
    protected static string $resource = EnrollmentsResource::class;

    protected function getHeaderActions(): array
    {
        return [EditAction::make()];
    }
}
