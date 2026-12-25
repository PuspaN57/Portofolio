<?php

namespace App\Filament\Widgets\Personal\Charts;

use App\Models\Personal\PersonalTask;
use Filament\Widgets\ChartWidget;

class ProductivityChartWidget extends ChartWidget
{
    protected static ?string $heading = 'Task Selesai (7 Hari Terakhir)';
    protected static ?int $sort = 4;
    protected int|string|array $columnSpan = 'half';

    protected function getData(): array
    {
        $userId = auth()->id();
        $labels = [];
        $data = [];

        for ($i = 6; $i >= 0; $i--) {
            $date = now()->subDays($i);
            $labels[] = $date->format('D, d M');

            $data[] = PersonalTask::where('user_id', $userId)
                ->where('status', 'done')
                ->whereDate('updated_at', $date)
                ->count();
        }

        return [
            'datasets' => [
                [
                    'label' => 'Task Selesai',
                    'data' => $data,
                    'backgroundColor' => '#E88A43',
                    'borderColor' => '#E88A43',
                ],
            ],
            'labels' => $labels,
        ];
    }

    protected function getType(): string
    {
        return 'bar';
    }
}
