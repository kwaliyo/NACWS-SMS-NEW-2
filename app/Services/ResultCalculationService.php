<?php

namespace App\Services;

use Illuminate\Support\Collection;

class ResultCalculationService
{
    /**
     * @param  iterable<float|int|string|null>  $scores
     * @return array{total: float, average: float, grade: string, remark: string}
     */
    public function calculate(iterable $scores): array
    {
        $scores = collect($scores)
            ->filter(fn ($score): bool => $score !== null && $score !== '')
            ->map(fn ($score): float => max(0, min(100, (float) $score)));

        $total = round($scores->sum(), 2);
        $average = $scores->count() > 0 ? round($total / $scores->count(), 2) : 0.0;

        return [
            'total' => $total,
            'average' => $average,
            'grade' => $this->gradeFor($average),
            'remark' => $this->remarkFor($average),
        ];
    }

    public function gradeFor(float|int|string|null $score): string
    {
        $score = (float) $score;

        return match (true) {
            $score >= 70 => 'A',
            $score >= 60 => 'B',
            $score >= 50 => 'C',
            $score >= 45 => 'D',
            $score >= 40 => 'E',
            default => 'F',
        };
    }

    public function remarkFor(float|int|string|null $score): string
    {
        return ((float) $score >= 40) ? 'Pass' : 'Fail';
    }
}
