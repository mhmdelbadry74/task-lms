<?php

namespace App\Filament\Resources\Courses\Widgets;

use Filament\Widgets\StatsOverviewWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;

use App\Models\Course;

class PopularCourse extends StatsOverviewWidget
{
    protected function getStats(): array
    {
        $course = Course::withCount('enrollments')
            ->orderByDesc('enrollments_count')
            ->first();

        return [
            Stat::make('Most Popular Course', $course?->title ?? 'N/A')
                ->description(($course?->enrollments_count ?? 0) . ' enrollments'),
        ];
    }
}
