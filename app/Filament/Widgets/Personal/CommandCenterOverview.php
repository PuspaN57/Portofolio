<?php

namespace App\Filament\Widgets\Personal;

use App\Models\Personal\PersonalGoal;
use App\Models\Personal\PersonalHabit;
use App\Models\Personal\PersonalHabitLog;
use Filament\Widgets\StatsOverviewWidget as BaseWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;
use Illuminate\Support\Facades\Schema;

class CommandCenterOverview extends BaseWidget
{
    protected static ?int $sort = 1;
    protected static ?string $pollingInterval = '60s';

    protected function getStats(): array
    {
        $dateStat = Stat::make('Tanggal & Waktu', now()->isoFormat('dddd, D MMM Y'))
            ->description(now()->format('H:i'))
            ->color('warning');

        $userId = auth()->id();

        // ---- Goal ----
        $goalCount = 0;
        $averageProgress = 0;

        if (Schema::hasTable('personal_goals')) {
            $goals = PersonalGoal::where('user_id', $userId)->where('status', 'in_progress');
            $goalCount = (clone $goals)->count();

            if (Schema::hasColumn('personal_goals', 'progress_percent')) {
                $averageProgress = (clone $goals)->avg('progress_percent') ?? 0;
            }
        }

        // ---- Habit ----
        $habits = 0;
        $habitsDoneToday = 0;

        if (Schema::hasTable('personal_habits')) {
            $habits = PersonalHabit::where('user_id', $userId)
                ->where('is_active', true)
                ->count();

            if (
                Schema::hasTable('personal_habit_logs')
                && Schema::hasColumn('personal_habit_logs', 'habit_id')
                && Schema::hasColumn('personal_habit_logs', 'logged_date')
                && Schema::hasColumn('personal_habit_logs', 'is_done')
            ) {
                $habitsDoneToday = PersonalHabitLog::whereDate('logged_date', today())
                    ->where('is_done', true)
                    ->whereHas('habit', fn ($q) => $q->where('user_id', $userId))
                    ->count();
            }
        }

        return [
            $dateStat,

            Stat::make('Goal Aktif', $goalCount)
                ->description('Dari 90 Days Challenge')
                ->color('info'),

            Stat::make('Habit Aktif', $habits)
                ->description("{$habitsDoneToday} diselesaikan hari ini")
                ->color('success'),

            Stat::make('Rata-rata Progress', round($averageProgress) . '%')
                ->description('Seluruh goal aktif')
                ->color('primary'),
        ];
    }
}