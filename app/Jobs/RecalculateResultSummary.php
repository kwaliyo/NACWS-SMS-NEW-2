<?php

namespace App\Jobs;

use App\Models\Result;
use App\Services\ResultCalculationService;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Queue\Queueable;

class RecalculateResultSummary implements ShouldQueue
{
    use Queueable;

    public function __construct(public int $resultId) {}

    public function handle(ResultCalculationService $calculator): void
    {
        $result = Result::query()->with('items')->findOrFail($this->resultId);
        $summary = $calculator->calculate($result->items->pluck('score'));

        $result->update([
            'total_score' => $summary['total'],
            'average_score' => $summary['average'],
            'grade' => $summary['grade'],
            'remark' => $summary['remark'],
        ]);
    }
}
