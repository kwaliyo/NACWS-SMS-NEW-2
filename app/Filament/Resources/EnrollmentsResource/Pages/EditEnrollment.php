<?php

namespace App\Filament\Resources\EnrollmentsResource\Pages;

use App\Filament\Resources\EnrollmentsResource;
use Filament\Actions\DeleteAction;
use Filament\Resources\Pages\EditRecord;

class EditEnrollment extends EditRecord
{
    protected static string $resource = EnrollmentsResource::class;

    protected function getHeaderActions(): array
    {
        return [DeleteAction::make()];
    }
}
