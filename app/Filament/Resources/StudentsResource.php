<?php

namespace App\Filament\Resources;

use App\Filament\Exports\StudentExporter;
use App\Filament\Imports\StudentImporter;
use App\Filament\Resources\StudentsResource\Pages;
use App\Filament\Resources\StudentsResource\RelationManagers\EnrollmentsRelationManager;
use App\Filament\Resources\StudentsResource\RelationManagers\ResultsRelationManager;
use App\Imports\StudentWorkbookImport;
use App\Models\CourseSet;
use App\Models\Student;
use Filament\Actions\Action;
use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Actions\ExportAction;
use Filament\Actions\ImportAction;
use Filament\Actions\ViewAction;
use Filament\Forms\Components\DatePicker;
use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Notifications\Notification;
use Filament\Resources\Resource;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Maatwebsite\Excel\Facades\Excel;

class StudentsResource extends Resource
{
    protected static ?string $model = Student::class;

    protected static string|\BackedEnum|null $navigationIcon = 'heroicon-o-identification';

    protected static ?string $navigationLabel = 'Students';

    protected static ?string $recordTitleAttribute = 'service_number';

    public static function form(Schema $schema): Schema
    {
        return $schema->components([
            Section::make('Service Information')
                ->schema([
                    TextInput::make('service_number')->required()->maxLength(50)->unique(ignoreRecord: true)->label('Service Number'),
                ])->columnSpan('full'),

            Section::make('Personal Information')
                ->schema([
                    TextInput::make('firstname')->required()->maxLength(255)->label('First Name'),
                    TextInput::make('middlename')->maxLength(255)->label('Middle Name'),
                    TextInput::make('surname')->required()->maxLength(255)->label('Surname'),
                    Select::make('sex')
                        ->options(['Male' => 'Male', 'Female' => 'Female'])
                        ->label('Sex'),
                    DatePicker::make('date_of_birth')->label('Date of Birth'),
                ])
                ->columns(2)
                ->columnSpan('full'),

            Section::make('Military/Service Details')
                ->schema([
                    Select::make('arm_of_service')
                        ->options([
                            'Nigerian Air Force' => 'Nigerian Air Force',
                            'Nigerian Navy' => 'Nigerian Navy',
                            'Nigerian Army' => 'Nigerian Army',
                        ])
                        ->label('Arm of Service'),
                    TextInput::make('rank')->maxLength(255)->label('Rank'),
                    TextInput::make('corp')->maxLength(255)->label('Corp'),
                    TextInput::make('formation')->maxLength(255)->label('Formation'),
                    DatePicker::make('date_of_ec')->label('Date of Entry Course'),
                ])
                ->columns(2)
                ->columnSpan('full'),

            Section::make('Contact Information')
                ->schema([
                    TextInput::make('email')->email()->maxLength(255)->label('Email Address'),
                    TextInput::make('phone_number')->maxLength(40)->label('Phone Number'),
                    Textarea::make('address')->maxLength(500)->label('Address')->columnSpan('full'),
                    TextInput::make('state')->maxLength(255)->label('State'),
                    TextInput::make('lga')->maxLength(255)->label('LGA'),
                ])
                ->columns(2)
                ->columnSpan('full'),

            Section::make('Personal Details')
                ->schema([
                    Select::make('blood_group')
                        ->options([
                            'O+' => 'O+', 'O-' => 'O-',
                            'A+' => 'A+', 'A-' => 'A-',
                            'B+' => 'B+', 'B-' => 'B-',
                            'AB+' => 'AB+', 'AB-' => 'AB-',
                        ])
                        ->label('Blood Group'),
                    Select::make('religion')
                        ->options([
                            'Christianity' => 'Christianity',
                            'Islam' => 'Islam',
                            'Traditional' => 'Traditional',
                            'Others' => 'Others',
                        ])
                        ->label('Religion'),
                    TextInput::make('qualifications')->maxLength(255)->label('Qualifications'),
                    TextInput::make('passport')->maxLength(255)->label('Passport Number'),
                ])
                ->columns(2)
                ->columnSpan('full'),

            Section::make('Bank Information')
                ->schema([
                    TextInput::make('bank_name')->maxLength(255)->label('Bank Name'),
                    TextInput::make('bank_account_number')->maxLength(255)->label('Bank Account Number'),
                ])
                ->columns(2)
                ->columnSpan('full'),

            Section::make('Next of Kin')
                ->schema([
                    TextInput::make('nok_name')->maxLength(255)->label('Name'),
                    TextInput::make('nok_phone_number')->maxLength(40)->label('Phone Number'),
                    TextInput::make('nok_relationship')->maxLength(255)->label('Relationship'),
                    Textarea::make('nok_address')->maxLength(500)->label('Address')->columnSpan('full'),
                ])
                ->columns(2)
                ->columnSpan('full'),

            Section::make('Legacy Fields (Deprecated)')
                ->schema([
                    TextInput::make('first_name')->maxLength(255)->label('First Name (Legacy)')->helperText('Use firstname field instead'),
                    TextInput::make('last_name')->maxLength(255)->label('Last Name (Legacy)')->helperText('Use surname field instead'),
                    TextInput::make('phone')->maxLength(40)->label('Phone (Legacy)')->helperText('Use phone_number field instead'),
                ])
                ->columns(2)
                ->columnSpan('full')
                ->collapsed(),
        ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->modifyQueryUsing(fn (Builder $query): Builder => $query->withCount(['enrollments', 'results']))
            ->columns([
                // TextColumn::make('service_number')->searchable()->sortable(),
                // TextColumn::make('rank')->searchable()->sortable()->toggleable(),
                TextColumn::make('full_name')->label('Name')->searchable(['firstname', 'surname'])->sortable(['surname', 'firstname', 'service_number']),
                TextColumn::make('arm_of_service')->label('Arm')->searchable()->toggleable(),
                // TextColumn::make('phone_number')->label('Phone')->searchable()->toggleable(),
                // TextColumn::make('email')->searchable()->toggleable(),
                TextColumn::make('enrollments_count')->label('Enrollments')->sortable(),
                TextColumn::make('results_count')->label('Results')->sortable(),
            ])
            ->headerActions([
                ImportAction::make('importStudents')->label('Import Students')->importer(StudentImporter::class)->chunkSize(500),
                // Action::make('importStudentWorkbook')
                //     ->label('Import Student XLSX')
                //     ->schema([
                //         Select::make('course_set_id')
                //             ->label('Course Set')
                //             ->options(fn (): array => CourseSet::query()->with('course:id,code')->latest()->get()->mapWithKeys(fn (CourseSet $set): array => [$set->id => $set->display_name])->all())
                //             ->searchable()
                //             ->preload()
                //             ->required(),
                //         FileUpload::make('file')
                //             ->acceptedFileTypes(['text/csv', 'application/vnd.ms-excel', 'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet'])
                //             ->disk('local')
                //             ->directory('imports/students')
                //             ->required(),
                //     ])
                //     ->action(function (array $data): void {
                //         Excel::queueImport(new StudentWorkbookImport((int) $data['course_set_id'], auth()->id()), (string) $data['file'], 'local');

                //         Notification::make()->title('Student workbook queued')->success()->send();
                //     }),
                ExportAction::make()
                    ->exporter(StudentExporter::class)
                    ->modifyQueryUsing(fn (Builder $query, array $options): Builder => filled($options['course_set_id'] ?? null)
                        ? $query->whereHas('courseSets', fn (Builder $query) => $query->whereKey($options['course_set_id']))
                        : $query),
            ])
            ->recordActions([
                Action::make('view')
                    ->label('View Profile')
                    ->icon('heroicon-o-user-circle')
                    ->url(fn ($record) => self::getUrl('profile', [
                        'record' => $record,
                    ])),
                ViewAction::make(),
                EditAction::make(),
            ])
            ->toolbarActions([
                BulkActionGroup::make([
                    DeleteBulkAction::make(),
                ]),
            ]);
    }

    public static function getRelations(): array
    {
        return [
            EnrollmentsRelationManager::class,
            ResultsRelationManager::class,
        ];
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListStudents::route('/'),
            'create' => Pages\CreateStudent::route('/create'),
            'view' => Pages\ViewStudent::route('/{record}'),
            'edit' => Pages\EditStudent::route('/{record}/edit'),
            'profile' => Pages\StudentProfile::route('/{record}/profile'),
        ];
    }
}
