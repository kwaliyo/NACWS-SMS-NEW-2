<?php

namespace App\Filament\Widgets;

use App\Models\Result;
use Filament\Widgets\ChartWidget;

class ResultStatisticsChart extends ChartWidget
{
    protected ?string $heading = 'Result Distribution';

    protected function getType(): string
    {
        return 'bar';
    }

    protected function getData(): array
    {
        $grades = Result::query()
            ->selectRaw('grade, count(*) as aggregate')
            ->groupBy('grade')
            ->pluck('aggregate', 'grade');

        $labels = ['A', 'B', 'C', 'D', 'E', 'F'];

        return [
            'datasets' => [[
                'label' => 'Students',
                'data' => collect($labels)->map(fn (string $grade): int => (int) ($grades[$grade] ?? 0))->all(),
                'backgroundColor' => '#1f2937',
            ]],
            'labels' => $labels,
        ];
    }
}
