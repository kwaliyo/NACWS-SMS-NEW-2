<?php

namespace App\Services;

use App\Models\Result;

class TranscriptService
{
    /**
     * @return array<string, mixed>
     */
    public function transcriptPayload(Result $result): array
    {
        $result->loadMissing('student', 'courseSet.course', 'items.module');

        return [
            'student' => $result->student->full_name,
            'service_number' => $result->student->service_number,
            'course_set' => $result->courseSet->display_name,
            'total_score' => $result->total_score,
            'average_score' => $result->average_score,
            'grade' => $result->grade,
            'remark' => $result->remark,
            'modules' => $result->items
                ->sortBy('module.sort_order')
                ->map(fn ($item): array => [
                    'module' => $item->module->name,
                    'score' => $item->score,
                    'grade' => $item->grade,
                    'remark' => $item->remark,
                ])
                ->values()
                ->all(),
        ];
    }
}
