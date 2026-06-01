<?php

namespace App\Filament\Resources\StudentsResource\Pages;

use App\Filament\Resources\StudentsResource;
use Filament\Actions\EditAction;

class ViewStudent extends StudentProfile
{
    protected static string $resource = StudentsResource::class;

    protected function getHeaderActions(): array
    {
        return [EditAction::make()];
    }
}
