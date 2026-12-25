<?php

namespace App\Filament\Widgets\Personal;

use App\Models\Personal\PersonalHabit;
use App\Models\Personal\PersonalHabitLog;
use Filament\Widgets\Widget;
use Illuminate\Support\Collection;
use Livewire\Attributes\Computed;

class HabitsTodayWidget extends Widget
{
    protected static string $view = 'filament.widgets.personal.habits-today-widget';

    protected int | string | array $columnSpan = 1;

    #[Computed]
    public function habits(): Collection
    {
        $habits = PersonalHabit::where('user_id', auth()->id())
            ->where('is_active', true)
            ->get();

        // Satu query untuk semua log hari ini, bukan satu per habit.
        $doneToday = PersonalHabitLog::whereIn('habit_id', $habits->pluck('id'))
            ->whereDate('logged_date', today())
            ->where('is_done', true)
            ->pluck('habit_id');

        return $habits->each(function ($habit) use ($doneToday) {
            $habit->done_today = $doneToday->contains($habit->id);
            $habit->streak = $habit->current_streak ?? 0;
        });
    }

    public function toggleHabit(int $habitId): void
    {
        $habit = PersonalHabit::where('user_id', auth()->id())
            ->findOrFail($habitId);

        $log = PersonalHabitLog::where('habit_id', $habit->id)
            ->whereDate('logged_date', today())
            ->first();

        if (! $log) {
            $log = new PersonalHabitLog();
            $log->habit_id = $habit->id;
            $log->logged_date = today();
        }

        $log->is_done = ! $log->is_done;
        $log->save();

        unset($this->habits); // supaya daftar dimuat ulang
    }
}