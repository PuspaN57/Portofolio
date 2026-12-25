<?php

namespace App\Filament\Pages;

use App\Models\Personal\PersonalTask;
use Filament\Pages\Page;

class TaskBoard extends Page
{
    protected static ?string $navigationIcon = 'heroicon-o-view-columns';
    protected static ?string $navigationGroup = 'Productivity';
    protected static ?string $navigationLabel = 'Task Board';
    protected static ?string $title = 'Task Board — Kanban & Planner';
    protected static ?int $navigationSort = 4;
    protected static string $view = 'filament.pages.task-board';

    public function getTasksByStatusProperty()
    {
        return PersonalTask::where('user_id', auth()->id())
            ->whereNull('parent_task_id')
            ->with('subtasks')
            ->orderBy('priority')
            ->get()
            ->groupBy('status');
    }

    public function getTasksThisWeekProperty()
    {
        $start = now()->startOfWeek();
        $end = now()->endOfWeek();
        return PersonalTask::where('user_id', auth()->id())
            ->whereBetween('deadline', [$start, $end])
            ->orderBy('deadline')
            ->get();
    }

    public function getTasksTodayProperty()
    {
        return PersonalTask::where('user_id', auth()->id())
            ->whereDate('deadline', now())
            ->orderBy('priority')
            ->get();
    }
}