<?php

namespace App\Filament\Widgets;

use App\Models\Enrollment;
use App\Models\Progress;
use Carbon\Carbon;
use Filament\Widgets\ChartWidget;

class EnrollmentCompletionChart extends ChartWidget
{
    protected static ?string $heading = 'Enrollments vs. Completions (last 6 weeks)';

    protected static ?int $sort = 2;

    protected function getData(): array
    {
        $labels = [];
        $enrollmentCounts = [];
        $completionCounts = [];

        for ($i = 5; $i >= 0; $i--) {
            $startOfWeek = Carbon::now()->subWeeks($i)->startOfWeek();
            $endOfWeek = (clone $startOfWeek)->endOfWeek();

            $labels[] = $startOfWeek->format('M j');

            $enrollmentCounts[] = Enrollment::whereBetween('created_at', [$startOfWeek, $endOfWeek])->count();
            $completionCounts[] = Progress::where('completed', true)
                ->whereBetween('completed_at', [$startOfWeek, $endOfWeek])
                ->count();
        }

        return [
            'datasets' => [
                [
                    'label' => 'Enrollments',
                    'data' => $enrollmentCounts,
                    'borderColor' => '#22d3ee',
                    'backgroundColor' => 'rgba(34, 211, 238, 0.2)',
                    'tension' => 0.4,
                ],
                [
                    'label' => 'Lesson completions',
                    'data' => $completionCounts,
                    'borderColor' => '#f59e0b',
                    'backgroundColor' => 'rgba(245, 158, 11, 0.2)',
                    'tension' => 0.4,
                ],
            ],
            'labels' => $labels,
        ];
    }

    protected function getType(): string
    {
        return 'line';
    }
}
