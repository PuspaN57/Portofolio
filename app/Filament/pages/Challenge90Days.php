<?php

namespace App\Filament\Pages;

use App\Models\Personal\PersonalGoal;
use Filament\Pages\Page;

class Challenge90Days extends Page
{
    protected static ?string $navigationIcon = 'heroicon-o-fire';
    protected static ?string $navigationGroup = 'Command Center';
    protected static ?string $navigationLabel = '90 Days Challenge';
    protected static ?string $title = '90 Days Challenge';
    protected static ?int $navigationSort = 2;
    protected static string $view = 'filament.pages.challenge-90-days';

    public function getGoalsProperty()
    {
        return PersonalGoal::where('user_id', auth()->id())
            ->where('is_90_days_challenge', true)
            ->with('checklists')
            ->orderBy('priority')
            ->get();
    }

    public function getStatsProperty(): array
    {
        $goals = $this->goals;
        $total = $goals->count();
        $achieved = $goals->where('status', 'achieved')->count();
        $inProgress = $goals->where('status', 'in_progress')->count();
        $overallProgress = $total ? round($goals->avg('progress_percent')) : 0;

        // Hitung durasi 90 hari: pakai goal pertama, atau default 90 hari dari sekarang
        $first = $goals->first();
        $start = $first?->start_date ?? now();
        $end = $first?->end_date ?? now()->addDays(90);
        $daysRemaining = max(0, now()->diffInDays($end, false));
        $daysTotal = max(1, $start->diffInDays($end));
        $daysElapsed = $daysTotal - $daysRemaining;

        return [
            'total' => $total,
            'achieved' => $achieved,
            'in_progress' => $inProgress,
            'overall_progress' => $overallProgress,
            'days_remaining' => $daysRemaining,
            'days_total' => $daysTotal,
            'days_elapsed' => $daysElapsed,
            'start' => $start,
            'end' => $end,
        ];
    }
}