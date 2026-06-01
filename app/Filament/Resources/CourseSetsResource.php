<?php

namespace App\Filament\Resources;

use App\Enums\CourseSetStatus;
use App\Filament\Clusters\Curriculum\CurriculumCluster;
use App\Filament\Exports\EnrollmentExporter;
use App\Filament\Exports\ResultExporter;
use App\Filament\Exports\StudentExporter;
use App\Filament\Imports\ResultImporter;
use App\Filament\Imports\StudentImporter;
use App\Filament\Resources\CourseSetsResource\Pages;
use App\Filament\Resources\CourseSetsResource\RelationManagers\EnrollmentsRelationManager;
use App\Filament\Resources\CourseSetsResource\RelationManagers\ResultsRelationManager;
use App\Imports\ResultWorkbookImport;
use App\Imports\StudentWorkbookImport;
use App\Models\CourseSet;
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
use Filament\Forms\Components\TextInput;
use Filament\Notifications\Notification;
use Filament\Resources\Resource;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Maatwebsite\Excel\Facades\Excel;

class CourseSetsResource extends Resource
{
    protected static ?string $model = CourseSet::class;

    protected static string|\BackedEnum|null $navigationIcon = 'heroicon-o-users';

    protected static ?string $cluster = CurriculumCluster::class;

    // protected static bool $shouldRegisterNavigation = false;

    protected static ?string $navigationLabel = 'Course Sets';

    public static function form(Schema $schema): Schema
    {
        return $schema->components([
            Section::make('Course Set')
                ->schema([
                    Select::make('course_id')->relationship('course', 'code')->required()->searchable()->preload(),
                    TextInput::make('code')->required()->maxLength(20)->helperText('Example: 12/26'),
                    DatePicker::make('start_date'),
                    DatePicker::make('end_date')->afterOrEqual('start_date'),
                    Select::make('status')
                        ->options(collect(CourseSetStatus::cases())->mapWithKeys(fn ($case): array => [$case->value => ucfirst($case->value)]))
                        ->default(CourseSetStatus::Planned->value)
                        ->required(),
                ])
                ->columns(2)
                ->columnSpan('full'),
        ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->modifyQueryUsing(fn (Builder $query): Builder => $query->with('course:id,code')->withCount(['enrollments', 'results']))
            ->columns([
                TextColumn::make('display_name')->label('Course Set')->searchable(['code'])->sortable(['code']),
                TextColumn::make('course.code')->label('Course')->badge(),
                TextColumn::make('status')->badge(),
                TextColumn::make('start_date')->date()->sortable(),
                TextColumn::make('end_date')->date()->sortable(),
                TextColumn::make('enrollments_count')->label('Enrollments')->sortable(),
                TextColumn::make('results_count')->label('Results')->sortable(),
            ])
            ->filters([
                SelectFilter::make('course')->relationship('course', 'code'),
                SelectFilter::make('status')->options(collect(CourseSetStatus::cases())->mapWithKeys(fn ($case): array => [$case->value => ucfirst($case->value)])),
            ])
            ->headerActions([
                ImportAction::make('importStudents')->label('Import Students')->importer(StudentImporter::class)->chunkSize(500),
                ImportAction::make('importResults')->label('Import Results')->importer(ResultImporter::class)->chunkSize(300),
                Action::make('importStudentWorkbook')
                    ->label('Import Student XLSX')
                    ->schema([
                        Select::make('course_set_id')
                            ->label('Course Set')
                            ->options(fn (): array => CourseSet::query()->with('course:id,code')->latest()->get()->mapWithKeys(fn (CourseSet $set): array => [$set->id => $set->display_name])->all())
                            ->searchable()
                            ->preload()
                            ->required(),
                        FileUpload::make('file')
                            ->label('Excel or CSV File')
                            ->acceptedFileTypes(['text/csv', 'application/vnd.ms-excel', 'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet'])
                            ->disk('local')
                            ->directory('imports/students')
                            ->required(),
                    ])
                    ->action(function (array $data): void {
                        Excel::queueImport(new StudentWorkbookImport((int) $data['course_set_id'], auth()->id()), (string) $data['file'], 'local');

                        Notification::make()->title('Student workbook queued')->success()->send();
                    }),
                Action::make('importResultWorkbook')
                    ->label('Import Result XLSX')
                    ->schema([
                        Select::make('course_set_id')
                            ->label('Course Set')
                            ->options(fn (): array => CourseSet::query()->with('course:id,code')->latest()->get()->mapWithKeys(fn (CourseSet $set): array => [$set->id => $set->display_name])->all())
                            ->searchable()
                            ->preload()
                            ->required(),
                        FileUpload::make('file')
                            ->label('Excel or CSV File')
                            ->acceptedFileTypes(['text/csv', 'application/vnd.ms-excel', 'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet'])
                            ->disk('local')
                            ->directory('imports/results')
                            ->required(),
                    ])
                    ->action(function (array $data): void {
                        Excel::queueImport(new ResultWorkbookImport((int) $data['course_set_id'], auth()->id()), (string) $data['file'], 'local');

                        Notification::make()->title('Result workbook queued')->success()->send();
                    }),
                ExportAction::make('exportStudents')
                    ->label('Export Students')
                    ->exporter(StudentExporter::class)
                    ->modifyQueryUsing(fn (Builder $query, array $options): Builder => filled($options['course_set_id'] ?? null)
                        ? $query->whereHas('courseSets', fn (Builder $query) => $query->whereKey($options['course_set_id']))
                        : $query),
                ExportAction::make('exportEnrollments')
                    ->label('Export Enrollments')
                    ->exporter(EnrollmentExporter::class)
                    ->modifyQueryUsing(fn (Builder $query, array $options): Builder => filled($options['course_set_id'] ?? null)
                        ? $query->where('course_set_id', $options['course_set_id'])
                        : $query),
                ExportAction::make('exportResults')
                    ->label('Export Results')
                    ->exporter(ResultExporter::class)
                    ->modifyQueryUsing(fn (Builder $query, array $options): Builder => filled($options['course_set_id'] ?? null)
                        ? $query->where('course_set_id', $options['course_set_id'])
                        : $query),
            ])
            ->recordActions([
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
            'index' => Pages\ListCourseSets::route('/'),
            'create' => Pages\CreateCourseSet::route('/create'),
            'view' => Pages\ViewCourseSet::route('/{record}'),
            'edit' => Pages\EditCourseSet::route('/{record}/edit'),
            'module-results' => Pages\ModuleResults::route('/{record}/module-results'),
        ];
    }
}
