<?php

namespace App\Filament\Resources;

use App\Enums\EnrollmentStatus;
use App\Filament\Exports\EnrollmentExporter;
use App\Filament\Resources\EnrollmentsResource\Pages;
use App\Models\Enrollment;
use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Actions\ExportAction;
use Filament\Actions\ViewAction;
use Filament\Forms\Components\DateTimePicker;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Resources\Resource;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;

class EnrollmentsResource extends Resource
{
    protected static ?string $model = Enrollment::class;

    protected static string|\BackedEnum|null $navigationIcon = 'heroicon-o-clipboard-document-check';

    protected static bool $shouldRegisterNavigation = false;

    protected static ?string $navigationLabel = 'Enrollments';

    public static function form(Schema $schema): Schema
    {
        return $schema->components([
            Section::make('Enrollment')
                ->schema([
                    Select::make('student_id')->relationship('student', 'service_number')->required()->searchable()->preload(),
                    Select::make('course_set_id')
                        ->relationship('courseSet', 'code', fn (Builder $query): Builder => $query->with('course:id,code'))
                        ->getOptionLabelFromRecordUsing(fn ($record): string => $record->display_name)
                        ->required()
                        ->searchable()
                        ->preload(),
                    TextInput::make('enrollment_number')->maxLength(80),
                    Select::make('status')
                        ->options(collect(EnrollmentStatus::cases())->mapWithKeys(fn ($case): array => [$case->value => ucfirst($case->value)]))
                        ->default(EnrollmentStatus::Active->value)
                        ->required(),
                    DateTimePicker::make('enrolled_at')->default(now()),
                ])
                ->columns(2),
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
                TextColumn::make('enrollment_number')->searchable()->toggleable(),
                TextColumn::make('status')->badge(),
                TextColumn::make('enrolled_at')->dateTime()->sortable(),
            ])
            ->filters([
                SelectFilter::make('status')->options(collect(EnrollmentStatus::cases())->mapWithKeys(fn ($case): array => [$case->value => ucfirst($case->value)])),
                SelectFilter::make('course_set_id')->relationship('courseSet', 'code'),
            ])
            ->headerActions([
                ExportAction::make()
                    ->exporter(EnrollmentExporter::class)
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

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListEnrollments::route('/'),
            'create' => Pages\CreateEnrollment::route('/create'),
            'view' => Pages\ViewEnrollment::route('/{record}'),
            'edit' => Pages\EditEnrollment::route('/{record}/edit'),
        ];
    }
}
