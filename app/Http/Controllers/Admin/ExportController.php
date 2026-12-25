<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Personal\PersonalTransaction;
use App\Models\Personal\PersonalTask;
use App\Models\Personal\PersonalGoal;
use Illuminate\Http\Request;

class ExportController extends Controller
{
    public function transactions(Request $request)
    {
        $userId = auth()->id();
        $query = PersonalTransaction::where('user_id', $userId);

        if ($request->filled('from')) {
            $query->where('transaction_date', '>=', $request->from);
        }
        if ($request->filled('to')) {
            $query->where('transaction_date', '<=', $request->to);
        }

        $transactions = $query->orderBy('transaction_date', 'desc')->get();

        $filename = 'transactions_' . now()->format('Ymd_His') . '.csv';
        $handle = fopen('php://temp', 'r+');

        fputcsv($handle, ['Date', 'Type', 'Title', 'Category', 'Amount', 'Method', 'Reference']);
        foreach ($transactions as $t) {
            fputcsv($handle, [
                $t->transaction_date->format('Y-m-d'),
                $t->type,
                $t->title,
                $t->category?->name,
                $t->amount,
                $t->payment_method,
                $t->reference,
            ]);
        }

        rewind($handle);
        $content = stream_get_contents($handle);
        fclose($handle);

        return response($content)
            ->header('Content-Type', 'text/csv')
            ->header('Content-Disposition', 'attachment; filename="' . $filename . '"');
    }

    public function tasks()
    {
        $tasks = PersonalTask::where('user_id', auth()->id())->orderBy('deadline')->get();

        $filename = 'tasks_' . now()->format('Ymd_His') . '.csv';
        $handle = fopen('php://temp', 'r+');

        fputcsv($handle, ['Title', 'Category', 'Status', 'Priority', 'Deadline', 'Progress']);
        foreach ($tasks as $t) {
            fputcsv($handle, [
                $t->title, $t->category, $t->status,
                $t->priority, $t->deadline?->format('Y-m-d'),
                $t->progress_percent . '%',
            ]);
        }

        rewind($handle);
        $content = stream_get_contents($handle);
        fclose($handle);

        return response($content)
            ->header('Content-Type', 'text/csv')
            ->header('Content-Disposition', 'attachment; filename="' . $filename . '"');
    }

    public function goals()
    {
        $goals = PersonalGoal::where('user_id', auth()->id())->orderBy('priority')->get();

        $filename = 'goals_' . now()->format('Ymd_His') . '.csv';
        $handle = fopen('php://temp', 'r+');

        fputcsv($handle, ['Title', 'Category', 'Status', 'Progress', 'Start', 'End']);
        foreach ($goals as $g) {
            fputcsv($handle, [
                $g->title, $g->category, $g->status,
                $g->progress_percent . '%',
                $g->start_date?->format('Y-m-d'),
                $g->end_date?->format('Y-m-d'),
            ]);
        }

        rewind($handle);
        $content = stream_get_contents($handle);
        fclose($handle);

        return response($content)
            ->header('Content-Type', 'text/csv')
            ->header('Content-Disposition', 'attachment; filename="' . $filename . '"');
    }
}