<?php

namespace App\Filament\Resources;

use App\Filament\Clusters\Curriculum\CurriculumCluster;
use App\Filament\Resources\CoursesResource\Pages;
use App\Filament\Resources\CoursesResource\RelationManagers\CourseSetsRelationManager;
use App\Filament\Resources\CoursesResource\RelationManagers\ModulesRelationManager;
use App\Models\Course;
use Filament\Actions\Action;
use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Actions\ViewAction;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Resources\Resource;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;
use Filament\Tables\Columns\IconColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;

class CoursesResource extends Resource
{
    protected static ?string $model = Course::class;

    protected static string|\BackedEnum|null $navigationIcon = 'heroicon-o-academic-cap';

    protected static ?string $cluster = CurriculumCluster::class;

    protected static ?string $navigationLabel = 'Courses';

    // protected static bool $shouldRegisterNavigation = false;

    protected static ?string $recordTitleAttribute = 'code';

    public static function form(Schema $schema): Schema
    {
        return $schema->components([
            Section::make('Course')
                ->schema([
                    TextInput::make('code')->required()->maxLength(10)->unique(ignoreRecord: true)->disabledOn('edit'),
                    TextInput::make('name')->required()->maxLength(255),
                    Textarea::make('description')->columnSpanFull(),
                    Toggle::make('is_active')->label('Active')->default(true),
                ])
                ->columns(2)
                ->columnSpan('full'),
        ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->modifyQueryUsing(fn (Builder $query): Builder => $query->withCount(['modules', 'courseSets']))
            ->columns([
                TextColumn::make('code')->searchable()->sortable()->badge(),
                TextColumn::make('name')->searchable()->sortable(),
                TextColumn::make('modules_count')->label('Modules')->sortable(),
                TextColumn::make('course_sets_count')->label('Course Sets')->sortable(),
                IconColumn::make('is_active')->boolean(),
                TextColumn::make('updated_at')->dateTime()->sortable()->toggleable(isToggledHiddenByDefault: true),
            ])
            ->recordActions([
                Action::make('open')
                    ->label('View Sets')
                    ->icon('heroicon-o-arrow-top-right-on-square')
                    ->url(fn ($record) => self::getUrl('sets', [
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
            ModulesRelationManager::class,
            CourseSetsRelationManager::class,
        ];
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListCourses::route('/'),
            'create' => Pages\CreateCourse::route('/create'),
            'view' => Pages\ViewCourse::route('/{record}'),
            'edit' => Pages\EditCourse::route('/{record}/edit'),
            'sets' => Pages\ViewSets::route('/{record}/sets'),
            'enrollments' => Pages\ViewSetsEnrollment::route('/{record}/enrollments'),
            'viewstudentprofile' => Pages\ViewStudentProfile::route('/{record}/student'),
        ];
    }
}
