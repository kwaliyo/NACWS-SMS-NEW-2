<?php

namespace App\Filament\Resources;

use App\Filament\Exports\ResultExporter;
use App\Filament\Exports\TranscriptExporter;
use App\Filament\Imports\ResultImporter;
use App\Filament\Resources\ResultsResource\Pages;
use App\Filament\Resources\ResultsResource\RelationManagers\ItemsRelationManager;
use App\Imports\ResultWorkbookImport;
use App\Models\CourseSet;
use App\Models\Result;
use Filament\Actions\Action;
use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Actions\ExportAction;
use Filament\Actions\ImportAction;
use Filament\Actions\ViewAction;
use Filament\Forms\Components\DateTimePicker;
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

class ResultsResource extends Resource
{
    protected static ?string $model = Result::class;

    protected static string|\BackedEnum|null $navigationIcon = 'heroicon-o-chart-bar-square';

    protected static ?string $navigationLabel = 'Results';

    protected static bool $shouldRegisterNavigation = false;

    public static function form(Schema $schema): Schema
    {
        return $schema->components([
            Section::make('Result Summary')
                ->schema([
                    Select::make('student_id')->relationship('student', 'service_number')->required()->searchable()->preload(),
                    Select::make('course_set_id')
                        ->relationship('courseSet', 'code', fn (Builder $query): Builder => $query->with('course:id,code'))
                        ->getOptionLabelFromRecordUsing(fn ($record): string => $record->display_name)
                        ->required()
                        ->searchable()
                        ->preload(),
                    TextInput::make('total_score')->numeric()->disabled(),
                    TextInput::make('average_score')->numeric()->disabled(),
                    TextInput::make('grade')->disabled(),
                    TextInput::make('remark')->disabled(),
                    DateTimePicker::make('published_at'),
                ])
                ->columns(2)
                ->columnSpan('full'),
        ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->modifyQueryUsing(fn (Builder $query): Builder => $query->with(['student:id,service_number,first_name,last_name', 'courseSet.course:id,code']))
            ->columns([
                TextColumn::make('student.service_number')->label('Service No')->searchable()->sortable(),
                TextColumn::make('student.full_name')->label('Student')->searchable(['students.first_name', 'students.last_name']),
                TextColumn::make('courseSet.display_name')->label('Course Set'),
                TextColumn::make('total_score')->numeric(2)->sortable(),
                TextColumn::make('average_score')->numeric(2)->sortable(),
                TextColumn::make('grade')->badge()->sortable(),
                TextColumn::make('remark')->badge(),
                TextColumn::make('published_at')->dateTime()->sortable(),
            ])
            ->filters([
                SelectFilter::make('course_set_id')->relationship('courseSet', 'code'),
                SelectFilter::make('grade')->options(['A' => 'A', 'B' => 'B', 'C' => 'C', 'D' => 'D', 'E' => 'E', 'F' => 'F']),
                SelectFilter::make('remark')->options(['Pass' => 'Pass', 'Fail' => 'Fail']),
            ])
            ->headerActions([
                ImportAction::make()->label('Import Results')->importer(ResultImporter::class)->chunkSize(300),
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
                            ->acceptedFileTypes(['text/csv', 'application/vnd.ms-excel', 'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet'])
                            ->disk('local')
                            ->directory('imports/results')
                            ->required(),
                    ])
                    ->action(function (array $data): void {
                        Excel::queueImport(new ResultWorkbookImport((int) $data['course_set_id'], auth()->id()), (string) $data['file'], 'local');

                        Notification::make()->title('Result workbook queued')->success()->send();
                    }),
                ExportAction::make('exportResults')
                    ->label('Export Results')
                    ->exporter(ResultExporter::class)
                    ->modifyQueryUsing(fn (Builder $query, array $options): Builder => filled($options['course_set_id'] ?? null)
                        ? $query->where('course_set_id', $options['course_set_id'])
                        : $query),
                ExportAction::make('exportTranscripts')
                    ->label('Export Transcripts')
                    ->exporter(TranscriptExporter::class)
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
            ItemsRelationManager::class,
        ];
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListResults::route('/'),
            'create' => Pages\CreateResult::route('/create'),
            'view' => Pages\ViewResult::route('/{record}'),
            'edit' => Pages\EditResult::route('/{record}/edit'),
        ];
    }
}
