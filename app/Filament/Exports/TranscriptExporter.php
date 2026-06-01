<?php

namespace App\Filament\Exports;

use App\Models\Result;
use App\Models\CourseSet;
use Filament\Actions\Exports\ExportColumn;
use Filament\Actions\Exports\Exporter;
use Filament\Actions\Exports\Models\Export;
use Filament\Forms\Components\Select;
use Filament\Schemas\Components\Component;

class TranscriptExporter extends Exporter
{
    protected static ?string $model = Result::class;

    public static function getColumns(): array
    {
        return [
            ExportColumn::make('student.service_number')->label('Service Number'),
            ExportColumn::make('student.full_name')->label('Student'),
            ExportColumn::make('courseSet.display_name')->label('Course Set'),
            ExportColumn::make('items')
                ->label('Module Scores')
                ->formatStateUsing(fn (Result $record): string => $record->items
                    ->map(fn ($item): string => "{$item->module->name}: {$item->score} ({$item->grade})")
                    ->join('; ')),
            ExportColumn::make('total_score')->label('Total'),
            ExportColumn::make('average_score')->label('Average'),
            ExportColumn::make('grade')->label('Final Grade'),
            ExportColumn::make('remark')->label('Remark'),
        ];
    }

    /**
     * @return array<Component>
     */
    public static function getOptionsFormComponents(): array
    {
        return [
            Select::make('course_set_id')
                ->label('Course Set')
                ->options(fn (): array => CourseSet::query()
                    ->with('course:id,code')
                    ->latest()
                    ->get()
                    ->mapWithKeys(fn (CourseSet $set): array => [$set->id => $set->display_name])
                    ->all())
                ->searchable()
                ->preload()
                ->helperText('Leave blank to export transcripts for all visible results.'),
        ];
    }

    public static function getCompletedNotificationBody(Export $export): string
    {
        return "{$export->successful_rows} transcript row(s) exported.";
    }
}
