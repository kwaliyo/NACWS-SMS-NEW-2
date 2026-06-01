<?php

namespace App\Filament\Resources\CourseSetsResource\Pages;

use App\Filament\Resources\CourseSetsResource;
use Filament\Actions\EditAction;
use Filament\Resources\Pages\ViewRecord;

class ViewCourseSet extends ViewRecord
{
    protected static string $resource = CourseSetsResource::class;

    protected function getHeaderActions(): array
    {
        return [EditAction::make()];
    }
}
