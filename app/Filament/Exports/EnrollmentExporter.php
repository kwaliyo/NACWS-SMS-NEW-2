<?php

namespace App\Filament\Exports;

use App\Models\Enrollment;
use App\Models\CourseSet;
use Filament\Actions\Exports\ExportColumn;
use Filament\Actions\Exports\Exporter;
use Filament\Actions\Exports\Models\Export;
use Filament\Forms\Components\Select;
use Filament\Schemas\Components\Component;

class EnrollmentExporter extends Exporter
{
    protected static ?string $model = Enrollment::class;

    public static function getColumns(): array
    {
        return [
            ExportColumn::make('student.service_number')->label('Service Number'),
            ExportColumn::make('student.full_name')->label('Student'),
            ExportColumn::make('courseSet.display_name')->label('Course Set'),
            ExportColumn::make('enrollment_number')->label('Enrollment Number'),
            ExportColumn::make('status')->label('Status'),
            ExportColumn::make('enrolled_at')->label('Enrolled At'),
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
                ->helperText('Leave blank to export all visible enrollments.'),
        ];
    }

    public static function getCompletedNotificationBody(Export $export): string
    {
        return "{$export->successful_rows} enrollment row(s) exported.";
    }
}
