<?php

namespace App\Services\Personal;

use App\Models\Personal\PersonalTask;
use App\Models\Personal\PersonalCompetition;
use App\Models\Personal\PersonalDebt;
use App\Models\Personal\PersonalGoal;
use App\Models\Personal\PersonalNotification;
use App\Models\User;
use Carbon\Carbon;

class ReminderService
{
    /**
     * Generate notifikasi untuk semua deadline yang mendekat.
     * Dipanggil dari scheduler (cron) atau manual.
     */
    public function generateAllReminders(): array
    {
        $stats = ['tasks' => 0, 'competitions' => 0, 'debts' => 0, 'goals' => 0];

        foreach (User::all() as $user) {
            $stats['tasks'] += $this->generateTaskReminders($user->id);
            $stats['competitions'] += $this->generateCompetitionReminders($user->id);
            $stats['debts'] += $this->generateDebtReminders($user->id);
            $stats['goals'] += $this->generateGoalReminders($user->id);
        }

        return $stats;
    }

    protected function generateTaskReminders(int $userId): int
    {
        $count = 0;
        $tasks = PersonalTask::where('user_id', $userId)
            ->whereNotIn('status', ['done', 'cancelled'])
            ->whereNotNull('deadline')
            ->whereBetween('deadline', [now()->startOfDay(), now()->addDays(3)])
            ->get();

        foreach ($tasks as $task) {
            $daysLeft = now()->diffInDays($task->deadline, false);
            $exists = PersonalNotification::where('user_id', $userId)
                ->where('related_type', 'task')
                ->where('related_id', $task->id)
                ->whereNull('read_at')
                ->whereDate('created_at', now())
                ->exists();

            if ($exists) continue;

            PersonalNotification::create([
                'user_id' => $userId,
                'title' => '⏰ Deadline: ' . $task->title,
                'message' => "Deadline dalam {$daysLeft} hari (" . $task->deadline->format('d M Y') . ')',
                'category' => 'task',
                'priority' => $daysLeft <= 1 ? 'urgent' : ($daysLeft <= 3 ? 'high' : 'normal'),
                'related_type' => 'task',
                'related_id' => $task->id,
                'remind_at' => $task->deadline,
                'action_url' => '/admin/personal-tasks/' . $task->id . '/edit',
            ]);
            $count++;
        }

        return $count;
    }

    protected function generateCompetitionReminders(int $userId): int
    {
        $count = 0;
        $competitions = PersonalCompetition::where('user_id', $userId)
            ->whereIn('status', ['discovered', 'considering', 'will_join', 'registered', 'working'])
            ->where(function ($q) {
                $q->whereBetween('registration_deadline', [now(), now()->addDays(7)])
                  ->orWhereBetween('submission_deadline', [now(), now()->addDays(7)]);
            })
            ->get();

        foreach ($competitions as $comp) {
            $exists = PersonalNotification::where('user_id', $userId)
                ->where('related_type', 'competition')
                ->where('related_id', $comp->id)
                ->whereNull('read_at')
                ->whereDate('created_at', now())
                ->exists();

            if ($exists) continue;

            if ($comp->registration_deadline && $comp->registration_deadline->isFuture()) {
                $daysLeft = now()->diffInDays($comp->registration_deadline, false);
                PersonalNotification::create([
                    'user_id' => $userId,
                    'title' => '🏆 Pendaftaran Lomba: ' . $comp->name,
                    'message' => "Batas pendaftaran dalam {$daysLeft} hari.",
                    'category' => 'competition',
                    'priority' => $daysLeft <= 2 ? 'urgent' : 'high',
                    'related_type' => 'competition',
                    'related_id' => $comp->id,
                ]);
                $count++;
            }

            if ($comp->submission_deadline && $comp->submission_deadline->isFuture()) {
                $daysLeft = now()->diffInDays($comp->submission_deadline, false);
                PersonalNotification::create([
                    'user_id' => $userId,
                    'title' => '📝 Deadline Lomba: ' . $comp->name,
                    'message' => "Deadline pengumpulan dalam {$daysLeft} hari.",
                    'category' => 'competition',
                    'priority' => $daysLeft <= 2 ? 'urgent' : 'high',
                    'related_type' => 'competition',
                    'related_id' => $comp->id,
                ]);
                $count++;
            }
        }

        return $count;
    }

    protected function generateDebtReminders(int $userId): int
    {
        $count = 0;
        $debts = PersonalDebt::where('user_id', $userId)
            ->where('status', 'active')
            ->whereNotNull('due_date')
            ->whereBetween('due_date', [now(), now()->addDays(7)])
            ->get();

        foreach ($debts as $debt) {
            $exists = PersonalNotification::where('user_id', $userId)
                ->where('related_type', 'debt')
                ->where('related_id', $debt->id)
                ->whereNull('read_at')
                ->whereDate('created_at', now())
                ->exists();

            if ($exists) continue;

            $daysLeft = now()->diffInDays($debt->due_date, false);
            PersonalNotification::create([
                'user_id' => $userId,
                'title' => '💳 Cicilan: ' . $debt->name,
                'message' => "Jatuh tempo dalam {$daysLeft} hari. Sisa: Rp " . number_format($debt->remaining_amount, 0, ',', '.'),
                'category' => 'finance',
                'priority' => $daysLeft <= 2 ? 'urgent' : 'high',
                'related_type' => 'debt',
                'related_id' => $debt->id,
            ]);
            $count++;
        }

        return $count;
    }

    protected function generateGoalReminders(int $userId): int
    {
        $count = 0;
        $goals = PersonalGoal::where('user_id', $userId)
            ->where('status', 'in_progress')
            ->whereBetween('end_date', [now(), now()->addDays(7)])
            ->get();

        foreach ($goals as $goal) {
            $exists = PersonalNotification::where('user_id', $userId)
                ->where('related_type', 'goal')
                ->where('related_id', $goal->id)
                ->whereNull('read_at')
                ->whereDate('created_at', now())
                ->exists();

            if ($exists) continue;

            $daysLeft = now()->diffInDays($goal->end_date, false);
            PersonalNotification::create([
                'user_id' => $userId,
                'title' => '🎯 Deadline Goal: ' . $goal->title,
                'message' => "Sisa {$daysLeft} hari. Progress: {$goal->progress_percent}%.",
                'category' => 'goal',
                'priority' => $daysLeft <= 2 ? 'urgent' : 'high',
                'related_type' => 'goal',
                'related_id' => $goal->id,
            ]);
            $count++;
        }

        return $count;
    }
}