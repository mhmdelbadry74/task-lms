<?php

declare(strict_types=1);

namespace App\Filament\Widgets;

use App\Models\Course;
use Filament\Support\Icons\Heroicon;
use Filament\Widgets\StatsOverviewWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;

class PopularCourseWidget extends StatsOverviewWidget
{
    protected static ?int $sort = 2;

    protected function getStats(): array
    {
        $course = Course::query()
            ->withCount('enrollments')
            ->orderByDesc('enrollments_count')
            ->first();

        return [
            Stat::make('Most popular course', $course?->title ?? '—')
                ->description(($course?->enrollments_count ?? 0).' enrollments')
                ->icon(Heroicon::OutlinedFire),
        ];
    }
}
