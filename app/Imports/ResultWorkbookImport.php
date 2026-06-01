<?php

namespace App\Imports;

use App\Data\ResultImportRow;
use App\Models\CourseSet;
use App\Models\User;
use App\Services\ResultImportService;
use Filament\Notifications\Notification;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Support\Collection;
use Maatwebsite\Excel\Concerns\RegistersEventListeners;
use Maatwebsite\Excel\Concerns\ToCollection;
use Maatwebsite\Excel\Concerns\WithChunkReading;
use Maatwebsite\Excel\Concerns\WithEvents;
use Maatwebsite\Excel\Concerns\WithHeadingRow;
use Maatwebsite\Excel\Events\AfterImport;
use Maatwebsite\Excel\Events\ImportFailed;

class ResultWorkbookImport implements ShouldQueue, ToCollection, WithChunkReading, WithEvents, WithHeadingRow
{
    use RegistersEventListeners;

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

    public function __construct(
        private readonly int $courseSetId,
        private readonly ?int $userId,
    ) {}

    public function collection(Collection $rows): void
    {
        $courseSet = CourseSet::query()->with('course.modules', 'enrollments.student')->findOrFail($this->courseSetId);
        $service = app(ResultImportService::class);

        foreach ($rows as $row) {
            if (blank($row['service_number'] ?? null)) {
                continue;
            }

            $service->import(
                new ResultImportRow(
                    serviceNumber: (string) $row['service_number'],
                    scoresByModule: collect(self::MODULE_COLUMNS)
                        ->mapWithKeys(fn (string $module, string $key): array => [$module => $row[$key] ?? null])
                        ->all(),
                ),
                $courseSet,
                $this->userId,
            );
        }
    }

    public function chunkSize(): int
    {
        return 300;
    }

    public function afterImport(AfterImport $event): void
    {
        $this->notify('Result workbook import completed', 'Results and module score items were processed for the selected course set.', 'success');
    }

    public function importFailed(ImportFailed $event): void
    {
        $this->notify('Result workbook import failed', $event->getException()->getMessage(), 'danger');
    }

    private function notify(string $title, string $body, string $status): void
    {
        $user = $this->userId ? User::query()->find($this->userId) : null;

        if (! $user) {
            return;
        }

        Notification::make()
            ->title($title)
            ->body($body)
            ->{$status}()
            ->sendToDatabase($user);
    }
}
