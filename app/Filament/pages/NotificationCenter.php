<?php

namespace App\Filament\Pages;

use App\Models\Personal\PersonalNotification;
use Filament\Pages\Page;

class NotificationCenter extends Page
{
    protected static ?string $navigationIcon = 'heroicon-o-bell';
    protected static ?string $navigationGroup = 'Command Center';
    protected static ?string $navigationLabel = 'Notifications';
    protected static ?string $title = 'Notification Center';
    protected static ?int $navigationSort = 5;
    protected static string $view = 'filament.pages.notification-center';

    public function getNotificationsProperty()
    {
        return PersonalNotification::where('user_id', auth()->id())
            ->orderByDesc('created_at')
            ->limit(50)
            ->get();
    }

        public function generateReminders(): void
    {
        $stats = app(\App\Services\Personal\ReminderService::class)->generateAllReminders();

        $total = array_sum($stats);

        \Filament\Notifications\Notification::make()
            ->title("✅ {$total} pengingat baru dibuat")
            ->body("Task: {$stats['tasks']}, Lomba: {$stats['competitions']}, Utang: {$stats['debts']}, Goal: {$stats['goals']}")
            ->success()
            ->send();

        $this->dispatch('$refresh');
    }

    public function getUnreadCountProperty(): int
    {
        return PersonalNotification::where('user_id', auth()->id())
            ->unread()->count();
    }

    public function markAllAsRead(): void
    {
        PersonalNotification::where('user_id', auth()->id())
            ->unread()->update(['read_at' => now()]);
    }

    public function markAsRead(int $id): void
    {
        $notif = PersonalNotification::where('user_id', auth()->id())->find($id);
        $notif?->markAsRead();
    }
}