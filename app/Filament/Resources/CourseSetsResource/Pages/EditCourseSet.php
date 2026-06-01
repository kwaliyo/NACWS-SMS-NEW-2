<?php

namespace App\Filament\Resources\CourseSetsResource\Pages;

use App\Filament\Resources\CourseSetsResource;
use Filament\Actions\DeleteAction;
use Filament\Resources\Pages\EditRecord;

class EditCourseSet extends EditRecord
{
    protected static string $resource = CourseSetsResource::class;

    protected function getHeaderActions(): array
    {
        return [DeleteAction::make()];
    }
}
