<?php

namespace App\Filament\Resources\CourseSetsResource\Pages;

use App\Filament\Resources\CourseSetsResource;
use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ListRecords;

class ListCourseSets extends ListRecords
{
    protected static string $resource = CourseSetsResource::class;

    protected function getHeaderActions(): array
    {
        return [CreateAction::make()];
    }
}
