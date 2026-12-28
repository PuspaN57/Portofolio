<?php

namespace App\Filament\Pages;

use Filament\Pages\Dashboard as BaseDashboard;

class Dashboard extends BaseDashboard
{
    protected static ?string $title = '🪐 Command Center';

    public function getWidgets(): array
    {
        return [
            \App\Filament\Widgets\Personal\CommandCenterOverview::class,
            \App\Filament\Widgets\Personal\QuickActionsWidget::class,
            \App\Filament\Widgets\Personal\HabitsTodayWidget::class,
            \App\Filament\Widgets\Personal\DailyMoodWidget::class,
            \App\Filament\Widgets\Personal\Charts\FinanceChartWidget::class,
            \App\Filament\Widgets\Personal\Charts\ProductivityChartWidget::class,
            \App\Filament\Widgets\Personal\Charts\HabitConsistencyChartWidget::class,
        ];
    }

    public function getColumns(): int|string|array
    {
        return 2;
    }
}