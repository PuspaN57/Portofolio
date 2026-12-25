<?php

namespace App\Filament\Widgets\Personal\Charts;

use App\Models\Personal\PersonalHabitLog;
use Filament\Widgets\ChartWidget;

class HabitConsistencyChartWidget extends ChartWidget
{
    protected static ?string $heading = 'Konsistensi Habit (30 Hari Terakhir)';
    protected static ?int $sort = 5;
    protected int|string|array $columnSpan = 'half';

    protected function getData(): array
    {
        $userId = auth()->id();
        $labels = [];
        $data = [];

        for ($i = 29; $i >= 0; $i--) {
            $date = now()->subDays($i);
            $labels[] = $date->format('d/m');

            $data[] = PersonalHabitLog::whereHas('habit', fn ($q) => $q->where('user_id', $userId))
                ->whereDate('logged_date', $date)
                ->where('is_done', true)
                ->count();
        }

        return [
            'datasets' => [
                [
                    'label' => 'Habit Selesai',
                    'data' => $data,
                    'borderColor' => '#B8A9E8',
                    'backgroundColor' => 'rgba(184, 169, 232, 0.2)',
                    'fill' => true,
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