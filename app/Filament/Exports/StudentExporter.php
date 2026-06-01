<?php

namespace App\Filament\Exports;

use App\Models\CourseSet;
use App\Models\Student;
use Filament\Actions\Exports\ExportColumn;
use Filament\Actions\Exports\Exporter;
use Filament\Actions\Exports\Models\Export;
use Filament\Forms\Components\Select;
use Filament\Schemas\Components\Component;

class StudentExporter extends Exporter
{
    protected static ?string $model = Student::class;

    public static function getColumns(): array
    {
        return [
            ExportColumn::make('service_number')->label('Service Number'),
            ExportColumn::make('firstname')->label('First Name'),
            ExportColumn::make('middlename')->label('Middle Name'),
            ExportColumn::make('surname')->label('Surname'),
            ExportColumn::make('sex')->label('Sex'),
            ExportColumn::make('date_of_birth')->label('Date of Birth'),
            ExportColumn::make('arm_of_service')->label('Arm of Service'),
            ExportColumn::make('rank')->label('Rank'),
            ExportColumn::make('corp')->label('Corp'),
            ExportColumn::make('formation')->label('Formation'),
            ExportColumn::make('date_of_ec')->label('Date of Entry Course'),
            ExportColumn::make('phone_number')->label('Phone'),
            ExportColumn::make('email')->label('Email'),
            ExportColumn::make('address')->label('Address'),
            ExportColumn::make('state')->label('State'),
            ExportColumn::make('lga')->label('LGA'),
            ExportColumn::make('blood_group')->label('Blood Group'),
            ExportColumn::make('religion')->label('Religion'),
            ExportColumn::make('qualifications')->label('Qualifications'),
            ExportColumn::make('bank_name')->label('Bank Name'),
            ExportColumn::make('bank_account_number')->label('Bank Account Number'),
            ExportColumn::make('nok_name')->label('Next of Kin Name'),
            ExportColumn::make('nok_phone_number')->label('Next of Kin Phone'),
            ExportColumn::make('nok_relationship')->label('Next of Kin Relationship'),
            ExportColumn::make('nok_address')->label('Next of Kin Address'),
            ExportColumn::make('passport')->label('Passport'),
            ExportColumn::make('courseSets.code')->label('Course Set Codes'),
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
                ->helperText('Leave blank to export all visible students.'),
        ];
    }

    public static function getCompletedNotificationBody(Export $export): string
    {
        return "{$export->successful_rows} student row(s) exported.";
    }
}
