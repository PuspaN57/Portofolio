<?php

namespace App\Filament\Widgets\Personal;

use App\Models\Personal\PersonalJournal;
use Filament\Widgets\Widget;

class DailyMoodWidget extends Widget
{
    protected static string $view = 'filament.widgets.personal.daily-mood-widget';
    protected int|string|array $columnSpan = 'half';
    protected static ?int $sort = 3;

    public function getTodayMoodProperty(): ?string
    {
        $journal = PersonalJournal::where('user_id', auth()->id())
            ->whereDate('journal_date', now())
            ->first();
        return $journal?->mood;
    }

    public function getMoodEmoji(?string $mood): string
    {
        return match ($mood) {
            'sangat_baik' => '😄',
            'baik' => '🙂',
            'netral' => '😐',
            'buruk' => '😔',
            'sangat_buruk' => '😢',
            default => '📝',
        };
    }
}