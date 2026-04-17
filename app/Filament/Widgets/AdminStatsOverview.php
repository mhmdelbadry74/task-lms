<?php

declare(strict_types=1);

namespace App\Filament\Widgets;

use App\Models\Certificate;
use App\Models\Course;
use App\Models\Enrollment;
use App\Models\Lesson;
use App\Models\User;
use Filament\Support\Icons\Heroicon;
use Filament\Widgets\StatsOverviewWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;

class AdminStatsOverview extends StatsOverviewWidget
{
    protected static ?int $sort = 1;

    protected function getStats(): array
    {
        return [
            Stat::make('Published courses', Course::query()->published()->count())
                ->description('Visible on the student site')
                ->icon(Heroicon::OutlinedAcademicCap),
            Stat::make('Total courses', Course::query()->count())
                ->description('Including drafts')
                ->icon(Heroicon::OutlinedRectangleStack),
            Stat::make('Students', User::query()->where('is_admin', false)->count())
                ->description('Registered non-admin accounts')
                ->icon(Heroicon::OutlinedUserGroup),
            Stat::make('Enrollments', Enrollment::query()->count())
                ->icon(Heroicon::OutlinedBookmarkSquare),
            Stat::make('Lessons', Lesson::query()->count())
                ->description('Excluding soft-deleted rows')
                ->icon(Heroicon::OutlinedPlayCircle),
            Stat::make('Certificates', Certificate::query()->count())
                ->description('Issued to students')
                ->icon(Heroicon::OutlinedTrophy),
        ];
    }
}
