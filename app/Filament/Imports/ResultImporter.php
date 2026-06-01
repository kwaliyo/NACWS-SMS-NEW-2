<?php

namespace App\Filament\Imports;

use App\Data\ResultImportRow;
use App\Models\CourseSet;
use App\Models\Result;
use App\Services\ResultImportService;
use Filament\Actions\Imports\ImportColumn;
use Filament\Actions\Imports\Importer;
use Filament\Actions\Imports\Models\Import;
use Filament\Forms\Components\Select;
use Filament\Schemas\Components\Component;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Validation\Rule;

class ResultImporter extends Importer
{
    protected static ?string $model = Result::class;

    private const MODULE_COLUMNS = [
        'networking_fundamentals' => 'Networking Fundamentals',
        'python_programming' => 'Python Programming',
        'system_administration' => 'System Administration',
        'ethical_hacking_essentials' => 'Ethical Hacking Essentials',
        'introduction_to_ai' => 'Introduction to AI',
        'cyber_law' => 'Cyber Law',
        'osint' => 'OSINT',
        'network_security' => 'Network Security',
        'ethical_hacking' => 'Ethical Hacking',
        'incident_response' => 'Incident Response',
        'soc_operations' => 'SOC Operations',
        'level_1' => 'Level 1',
        'level_2' => 'Level 2',
        'level_3' => 'Level 3',
    ];

    public static function getColumns(): array
    {
        return [
            ImportColumn::make('service_number')
                ->label('Service Number')
                ->requiredMapping()
                ->rules(['required', 'string', 'max:50'])
                ->example('NAF/2026/001'),
            ...collect(self::MODULE_COLUMNS)->map(
                fn (string $label, string $key): ImportColumn => ImportColumn::make($key)
                    ->label($label)
                    ->exampleHeader($label)
                    ->guess([$label, $key])
                    ->numeric(decimalPlaces: 2)
                    ->rules(['nullable', 'numeric', 'between:0,100'])
                    ->example('78'),
            )->all(),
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
        return new Result;
    }

    public function fillRecord(): void {}

    public function saveRecord(): void
    {
        $courseSet = CourseSet::query()
            ->with('course.modules', 'enrollments.student')
            ->findOrFail($this->options['course_set_id']);

        app(ResultImportService::class)->import(
            new ResultImportRow(
                serviceNumber: (string) $this->data['service_number'],
                scoresByModule: collect(self::MODULE_COLUMNS)
                    ->mapWithKeys(fn (string $module, string $key): array => [$module => $this->data[$key] ?? null])
                    ->all(),
            ),
            $courseSet,
            $this->import->user_id,
        );
    }

    public static function getCompletedNotificationBody(Import $import): string
    {
        $body = "{$import->successful_rows} result row(s) processed.";

        if ($failedRowsCount = $import->getFailedRowsCount()) {
            $body .= " {$failedRowsCount} row(s) failed validation.";
        }

        return $body;
    }
}
