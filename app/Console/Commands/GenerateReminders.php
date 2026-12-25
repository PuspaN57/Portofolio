<?php

namespace App\Console\Commands;

use App\Services\Personal\ReminderService;
use Illuminate\Console\Command;

class GenerateReminders extends Command
{
    protected $signature = 'puspa:generate-reminders';
    protected $description = 'Generate notifications for upcoming deadlines';

    public function handle(ReminderService $service)
    {
        $stats = $service->generateAllReminders();
        $this->info('Reminders generated:');
        foreach ($stats as $key => $count) {
            $this->line("  - {$key}: {$count}");
        }
        return Command::SUCCESS;
    }
}