<?php

namespace App\Filament\Imports;

use App\Data\StudentImportRow;
use App\Models\CourseSet;
use App\Models\Student;
use App\Services\StudentImportService;
use Filament\Actions\Imports\ImportColumn;
use Filament\Actions\Imports\Importer;
use Filament\Actions\Imports\Models\Import;
use Filament\Forms\Components\Select;
use Filament\Schemas\Components\Component;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Validation\Rule;

class StudentImporter extends Importer
{
    protected static ?string $model = Student::class;

    public static function getColumns(): array
    {
        return [

            ImportColumn::make('enrollment_number')
                ->label('Enrollment Number')
                ->rules(['required', 'string', 'max:80'])
                ->example('IC3-12-001'),

            ImportColumn::make('service_number')
                ->label('Service Number')
                ->rules(['required', 'string', 'max:50'])
                ->guess(['service_number', 'service no', 'service_number'])
                ->example('NAF/2026/001'),

            ImportColumn::make('arm_of_service')
                ->label('Arm of Service')
                ->rules(['required', 'string', 'max:255'])
                ->example('Nigerian Air Force'),

            ImportColumn::make('rank')
                ->label('Rank')
                ->rules(['required', 'string', 'max:255'])
                ->example('Flight Lieutenant'),

            ImportColumn::make('surname')
                ->label('Surname')
                ->rules(['required', 'string', 'max:255'])
                ->example('Okoro'),

            ImportColumn::make('middlename')
                ->label('Middle Name')
                ->rules(['nullable', 'string', 'max:255'])
                ->example('Chinwe'),

            ImportColumn::make('firstname')
                ->label('First Name')
                ->rules(['required', 'string', 'max:255'])
                ->example('Amina'),

            ImportColumn::make('sex')
                ->label('Sex')
                ->rules(['required', 'string', 'max:10'])
                ->guess(['sex', 'gender'])
                ->example('Female'),

            ImportColumn::make('date_of_birth')
                ->label('Date of Birth')
                ->rules(['required', 'string'])
                ->guess(['date_of_birth', 'dob'])
                ->example('1990-02-15'),

            // ImportColumn::make('enrollment_number')
            //     ->label('Enrollment Number')
            //     ->rules(['nullable', 'string', 'max:80'])
            //     ->example('IC3-12-001'),
            // // Additional fields added to support extended student profile
            // ImportColumn::make('middlename')
            //     ->label('Middle Name')
            //     ->rules(['nullable', 'string', 'max:255'])
            //     ->guess(['middlename', 'middle_name', 'middle name'])
            //     ->example('Chinwe'),
            // ImportColumn::make('surname')
            //     ->label('Surname')
            //     ->rules(['nullable', 'string', 'max:255'])
            //     ->guess(['surname', 'family_name'])
            //     ->example('Okoro'),

            ImportColumn::make('blood_group')
                ->label('Blood Group')
                ->rules(['required', 'string', 'max:10'])
                ->example('O+'),

            ImportColumn::make('religion')
                ->label('Religion')
                ->rules(['required', 'string', 'max:100'])
                ->example('Christianity'),

            ImportColumn::make('state')
                ->label('State')
                ->rules(['required', 'string', 'max:255'])
                ->example('Lagos'),

            ImportColumn::make('lga')
                ->label('LGA')
                ->rules(['required', 'string', 'max:255'])
                ->example('Ikeja'),

            ImportColumn::make('email')
                ->label('Email')
                ->rules(['required', 'string', 'max:255'])
                ->example('amina.okoro@example.test'),

            ImportColumn::make('phone_number')
                ->label('Phone Number')
                ->rules(['required', 'string', 'max:40'])
                ->example('08030000000'),

            ImportColumn::make('qualifications')
                ->label('Qualifications')
                ->rules(['required', 'string', 'max:255'])
                ->example('HND'),

            ImportColumn::make('corp')
                ->label('Corp')
                ->rules(['required', 'string', 'max:255'])
                ->example('Signals'),

            ImportColumn::make('formation')
                ->label('Formation')
                ->rules(['required', 'string', 'max:255'])
                ->example('1 Flying Training Squadron'),

            ImportColumn::make('date_of_ec')
                ->label('Date of Entry Course')
                ->rules(['required', 'string', 'max:255'])
                ->example('2020-01-15'),

            ImportColumn::make('address')
                ->label('Address')
                ->rules(['required', 'string', 'max:500'])
                ->example('123 Airforce Barracks'),

            // ImportColumn::make('bank_name')
            //     ->label('Bank Name')
            //     ->rules(['nullable', 'string', 'max:255'])
            //     ->example('GTBank'),
            // ImportColumn::make('bank_account_number')
            //     ->label('Bank Account Number')
            //     ->rules(['nullable', 'string', 'max:255'])
            //     ->example('0123456789'),

            ImportColumn::make('nok_name')
                ->label('Next of Kin Name')
                ->rules(['required', 'string', 'max:255'])
                ->example('Jane Doe'),

            ImportColumn::make('nok_phone_number')
                ->label('Next of Kin Phone')
                ->rules(['required', 'string', 'max:40'])
                ->example('08040000000'),

            ImportColumn::make('nok_relationship')
                ->label('Next of Kin Relationship')
                ->rules(['required', 'string', 'max:255'])
                ->example('Spouse'),

            ImportColumn::make('nok_address')
                ->label('Next of Kin Address')
                ->rules(['required', 'string', 'max:500'])
                ->example('123 Relative St'),

            ImportColumn::make('passport')
                ->label('Passport Number')
                ->rules(['nullable', 'string'])
                ->example('A12345678'),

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
                ->required()
                ->rules([Rule::exists('course_sets', 'id')]),
        ];
    }

    public function resolveRecord(): ?Model
    {
        return new Student;
    }

    public function fillRecord(): void {}

    public function saveRecord(): void
    {
        $courseSet = CourseSet::query()->findOrFail($this->options['course_set_id']);
        app(StudentImportService::class)->import(
            new StudentImportRow(
                serviceNumber: (string) ($this->data['service_number'] ?? ''),
                firstName: (string) ($this->data['firstname'] ?? ($this->data['first_name'] ?? '')),
                middleName: $this->data['middlename'] ?? ($this->data['middle_name'] ?? null),
                lastName: (string) ($this->data['surname'] ?? ($this->data['last_name'] ?? '')),
                phone: $this->data['phone'] ?? null,
                phoneNumber: $this->data['phone_number'] ?? null,
                email: $this->data['email'] ?? null,
                enrollmentNumber: $this->data['enrollment_number'] ?? null,

                sex: $this->data['sex'] ?? null,
                dateOfBirth: $this->data['date_of_birth'] ?? '',

                armOfService: $this->data['arm_of_service'] ?? null,
                rank: $this->data['rank'] ?? null,
                corp: $this->data['corp'] ?? null,
                formation: $this->data['formation'] ?? null,
                dateOfEc: $this->data['date_of_ec'] ?? '',

                bloodGroup: $this->data['blood_group'] ?? null,
                religion: $this->data['religion'] ?? null,
                qualifications: $this->data['qualifications'] ?? null,

                address: $this->data['address'] ?? null,
                state: $this->data['state'] ?? null,
                lga: $this->data['lga'] ?? null,

                nokName: $this->data['nok_name'] ?? null,
                nokPhoneNumber: $this->data['nok_phone_number'] ?? null,
                nokRelationship: $this->data['nok_relationship'] ?? null,
                nokAddress: $this->data['nok_address'] ?? null,

                passport: $this->data['passport'] ?? null,
            ),
            $courseSet,
            $this->import->user_id,
        );
    }

    public static function getCompletedNotificationBody(Import $import): string
    {
        $body = "{$import->successful_rows} student row(s) imported and enrolled.";

        if ($failedRowsCount = $import->getFailedRowsCount()) {
            $body .= " {$failedRowsCount} row(s) failed validation.";
        }

        return $body;
    }
}
