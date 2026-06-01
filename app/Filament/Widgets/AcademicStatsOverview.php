<?php

namespace App\Filament\Widgets;

use App\Enums\EnrollmentStatus;
use App\Models\CourseSet;
use App\Models\Enrollment;
use App\Models\Result;
use App\Models\Student;
use Filament\Widgets\StatsOverviewWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;

class AcademicStatsOverview extends StatsOverviewWidget
{
    protected function getStats(): array
    {
        $results = Result::query();
        $totalResults = (clone $results)->count();
        $passRate = $totalResults > 0
            ? round(((clone $results)->where('remark', 'Pass')->count() / $totalResults) * 100, 1)
            : 0;

        return [
            Stat::make('Total Students', Student::query()->count())->icon('heroicon-o-identification')->color('primary'),
            Stat::make('Course Sets', CourseSet::query()->count())->icon('heroicon-o-users')->color('info'),
            Stat::make('Active Enrollments', Enrollment::query()->where('status', EnrollmentStatus::Active)->count())->icon('heroicon-o-clipboard-document-check')->color('success'),
            Stat::make('Pass Rate', "{$passRate}%")->icon('heroicon-o-chart-bar-square')->color($passRate >= 70 ? 'success' : 'warning'),
        ];
    }
}
