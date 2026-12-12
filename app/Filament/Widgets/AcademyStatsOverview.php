<?php

namespace App\Filament\Widgets;

use App\Models\Course;
use App\Models\Enrollment;
use App\Models\Progress;
use Carbon\Carbon;
use Filament\Widgets\StatsOverviewWidget as BaseWidget;
use Filament\Widgets\StatsOverviewWidget\Card;

class AcademyStatsOverview extends BaseWidget
{
    protected static ?int $sort = 1;

    protected function getCards(): array
    {
        $totalCourses = Course::count();
        $activeEnrollments = Enrollment::where('status', 'active')->count();
        $activeStudents = Enrollment::where('status', 'active')->distinct('user_id')->count('user_id');

        $completedLessons = Progress::where('completed', true)->count();
        $totalProgress = max(Progress::count(), 1);
        $completionRate = round(($completedLessons / $totalProgress) * 100, 1);

        $completedThisWeek = Progress::where('completed', true)
            ->where('completed_at', '>=', Carbon::now()->startOfWeek())
            ->count();

        return [
            Card::make('Total courses', $totalCourses)
                ->description('Published & draft courses')
                ->icon('heroicon-o-academic-cap')
                ->color('primary'),
            Card::make('Active enrollments', $activeEnrollments)
                ->description("Across {$activeStudents} students")
                ->descriptionIcon('heroicon-o-user-group')
                ->icon('heroicon-o-clipboard-document-check')
                ->color('success'),
            Card::make('Lessons completed', $completedLessons)
                ->description('All-time completions')
                ->descriptionIcon('heroicon-o-check-circle')
                ->icon('heroicon-o-play-circle')
                ->color('info'),
            Card::make('Avg completion rate', $completionRate . '%')
                ->description('Completed vs. tracked lessons')
                ->icon('heroicon-o-chart-bar')
                ->color($completionRate >= 60 ? 'success' : 'warning')
                ->extraAttributes(['class' => 'min-w-[16rem]']),
            Card::make('Completed this week', $completedThisWeek)
                ->description('Since ' . Carbon::now()->startOfWeek()->format('M j'))
                ->icon('heroicon-o-calendar-days')
                ->color('amber'),
        ];
    }
}
