<?php

namespace App\Filament\Widgets\Personal;

use Filament\Widgets\Widget;

class QuickActionsWidget extends Widget
{
    protected static string $view = 'filament.widgets.personal.quick-actions-widget';
    protected int|string|array $columnSpan = 'full';
    protected static ?int $sort = 4;

    public function getActions(): array
    {
        return [
            ['label' => 'Task Baru', 'emoji' => '✅', 'url' => '/admin/personal-tasks/create', 'color' => 'bg-mint'],
            ['label' => 'Transaksi', 'emoji' => '💰', 'url' => '/admin/personal-transactions/create', 'color' => 'bg-butter'],
            ['label' => 'Goal Baru', 'emoji' => '🎯', 'url' => '/admin/personal-goals/create', 'color' => 'bg-pink'],
            ['label' => 'Lomba', 'emoji' => '🏆', 'url' => '/admin/personal-competitions/create', 'color' => 'bg-lavender'],
            ['label' => 'Habit', 'emoji' => '🔁', 'url' => '/admin/personal-habits/create', 'color' => 'bg-peach'],
            ['label' => 'Jurnal', 'emoji' => '📔', 'url' => '/admin/personal-journals/create', 'color' => 'bg-lavender'],
            ['label' => 'Tabungan', 'emoji' => '🏦', 'url' => '/admin/personal-savings-goals/create', 'color' => 'bg-mint'],
            ['label' => 'Event', 'emoji' => '📅', 'url' => '/admin/personal-events/create', 'color' => 'bg-pink'],
        ];
    }
}