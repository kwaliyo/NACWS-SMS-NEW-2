<?php

namespace App\Imports;

use App\Data\StudentImportRow;
use App\Models\CourseSet;
use App\Models\User;
use App\Services\StudentImportService;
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

class StudentWorkbookImport implements ShouldQueue, ToCollection, WithChunkReading, WithEvents, WithHeadingRow
{
    use RegistersEventListeners;

    public function __construct(
        private readonly int $courseSetId,
        private readonly ?int $userId,
    ) {}

    public function collection(Collection $rows): void
    {
        $courseSet = CourseSet::query()->findOrFail($this->courseSetId);
        $service = app(StudentImportService::class);

        foreach ($rows as $row) {
            if (blank($row['service_number'] ?? null)) {
                continue;
            }

            $service->import(
                new StudentImportRow(
                    serviceNumber: (string) $row['service_number'],
                    firstName: (string) $row['first_name'],
                    lastName: (string) $row['last_name'],
                    phone: $row['phone'] ?? null,
                    email: $row['email'] ?? null,
                    enrollmentNumber: $row['enrollment_number'] ?? null,
                ),
                $courseSet,
                $this->userId,
            );
        }
    }

    public function chunkSize(): int
    {
        return 500;
    }

    public function afterImport(AfterImport $event): void
    {
        $this->notify('Student workbook import completed', 'Students were processed and enrolled for the selected course set.', 'success');
    }

    public function importFailed(ImportFailed $event): void
    {
        $this->notify('Student workbook import failed', $event->getException()->getMessage(), 'danger');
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
