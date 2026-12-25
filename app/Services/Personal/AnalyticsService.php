<?php

namespace App\Services\Personal;

use App\Models\Personal\PersonalTask;
use App\Models\Personal\PersonalTransaction;
use App\Models\Personal\PersonalSavingsGoal;
use App\Models\Personal\PersonalGoal;
use App\Models\Personal\PersonalHabit;
use App\Models\Personal\PersonalHabitLog;
use App\Models\Personal\PersonalFreelanceProject;
use App\Models\Personal\PersonalSkillLog;
use App\Models\Personal\PersonalJournal;

class AnalyticsService
{
    public function __construct(protected int $userId) {}

    /**
     * Ringkasan produktivitas: task selesai, habit, goal progress.
     */
    public function productivitySummary(string $period = 'week'): array
    {
        $start = $period === 'month' ? now()->startOfMonth() : now()->startOfWeek();
        $end = $period === 'month' ? now()->endOfMonth() : now()->endOfWeek();

        $tasksCompleted = PersonalTask::where('user_id', $this->userId)
            ->where('status', 'done')
            ->whereBetween('updated_at', [$start, $end])
            ->count();

        $tasksTotal = PersonalTask::where('user_id', $this->userId)
            ->whereBetween('deadline', [$start, $end])
            ->count();

        $habitsLogged = PersonalHabitLog::whereHas('habit', fn ($q) => $q->where('user_id', $this->userId))
            ->whereBetween('logged_date', [$start, $end])
            ->where('is_done', true)
            ->count();

        $activeGoals = PersonalGoal::where('user_id', $this->userId)
            ->where('status', 'in_progress')->count();

        $avgGoalProgress = PersonalGoal::where('user_id', $this->userId)
            ->where('status', 'in_progress')->get()
            ->avg('progress_percent') ?? 0;

        return [
            'tasks_completed' => $tasksCompleted,
            'tasks_total' => $tasksTotal,
            'tasks_completion_rate' => $tasksTotal > 0 ? round(($tasksCompleted / $tasksTotal) * 100) : 0,
            'habits_logged' => $habitsLogged,
            'active_goals' => $activeGoals,
            'avg_goal_progress' => round($avgGoalProgress),
        ];
    }

    /**
     * Ringkasan keuangan periode tertentu.
     */
    public function financeSummary(string $period = 'month'): array
    {
        $start = $period === 'month' ? now()->startOfMonth() : now()->startOfWeek();
        $end = $period === 'month' ? now()->endOfMonth() : now()->endOfWeek();

        $income = PersonalTransaction::where('user_id', $this->userId)
            ->where('type', 'income')
            ->whereBetween('transaction_date', [$start, $end])
            ->sum('amount');

        $expense = PersonalTransaction::where('user_id', $this->userId)
            ->where('type', 'expense')
            ->whereBetween('transaction_date', [$start, $end])
            ->sum('amount');

        $totalSavings = PersonalSavingsGoal::where('user_id', $this->userId)
            ->where('status', 'active')->sum('current_amount');

        return [
            'income' => $income,
            'expense' => $expense,
            'balance' => $income - $expense,
            'total_savings' => $totalSavings,
        ];
    }

    /**
     * Progress freelance: proyek aktif, pendapatan, klien aktif.
     */
    public function freelanceSummary(): array
    {
        $activeProjects = PersonalFreelanceProject::where('user_id', $this->userId)
            ->whereIn('status', ['quoted', 'in_progress', 'review'])->count();

        $completedProjects = PersonalFreelanceProject::where('user_id', $this->userId)
            ->where('status', 'completed')->count();

        $totalRevenue = PersonalFreelanceProject::where('user_id', $this->userId)
            ->where('status', 'completed')->sum('paid_amount');

        $pendingPayments = PersonalFreelanceProject::where('user_id', $this->userId)
            ->whereIn('status', ['in_progress', 'review'])
            ->get()->sum(fn ($p) => $p->remaining_amount);

        return [
            'active_projects' => $activeProjects,
            'completed_projects' => $completedProjects,
            'total_revenue' => $totalRevenue,
            'pending_payments' => $pendingPayments,
        ];
    }

    /**
     * Skill development: total jam belajar bulan ini, skill teraktif.
     */
    public function skillSummary(): array
    {
        $monthStart = now()->startOfMonth();

        $totalMinutesThisMonth = PersonalSkillLog::whereHas('skill', fn ($q) => $q->where('user_id', $this->userId))
            ->where('log_date', '>=', $monthStart)
            ->sum('duration_minutes');

        $topSkill = PersonalSkillLog::whereHas('skill', fn ($q) => $q->where('user_id', $this->userId))
            ->where('log_date', '>=', $monthStart)
            ->selectRaw('skill_id, SUM(duration_minutes) as total')
            ->groupBy('skill_id')
            ->orderByDesc('total')
            ->with('skill')
            ->first();

        return [
            'total_hours_this_month' => round($totalMinutesThisMonth / 60, 1),
            'top_skill' => $topSkill?->skill?->name,
            'top_skill_hours' => $topSkill ? round($topSkill->total / 60, 1) : 0,
        ];
    }

    /**
     * Journal consistency: berapa hari menulis jurnal bulan ini.
     */
    public function journalSummary(): array
    {
        $monthStart = now()->startOfMonth();
        $daysWritten = PersonalJournal::where('user_id', $this->userId)
            ->where('journal_date', '>=', $monthStart)
            ->count();

        $avgEnergy = PersonalJournal::where('user_id', $this->userId)
            ->where('journal_date', '>=', $monthStart)
            ->avg('energy_level');

        return [
            'days_written_this_month' => $daysWritten,
            'avg_energy' => round($avgEnergy ?? 0, 1),
        ];
    }
}