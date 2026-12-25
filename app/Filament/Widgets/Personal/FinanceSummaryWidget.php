<?php

namespace App\Filament\Widgets\Personal;

use App\Models\Personal\PersonalTransaction;
use App\Models\Personal\PersonalSavingsGoal;
use App\Models\Personal\PersonalDebt;
use Filament\Widgets\StatsOverviewWidget as BaseWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;

class FinanceSummaryWidget extends BaseWidget
{
    protected static ?int $sort = 2;

    protected function getStats(): array
    {
        $userId = auth()->id();
        $monthStart = now()->startOfMonth();

        $incomeThisMonth = PersonalTransaction::where('user_id', $userId)
            ->where('type', 'income')
            ->where('transaction_date', '>=', $monthStart)
            ->sum('amount');

        $expenseThisMonth = PersonalTransaction::where('user_id', $userId)
            ->where('type', 'expense')
            ->where('transaction_date', '>=', $monthStart)
            ->sum('amount');

        $balanceThisMonth = $incomeThisMonth - $expenseThisMonth;

        $totalSavings = PersonalSavingsGoal::where('user_id', $userId)
            ->where('status', 'active')->sum('current_amount');

        $totalDebt = PersonalDebt::where('user_id', $userId)
            ->where('status', 'active')
            ->get()->sum(fn ($d) => $d->remaining_amount);

        return [
            Stat::make('Pemasukan Bulan Ini', 'Rp '.number_format($incomeThisMonth, 0, ',', '.'))
                ->color('success'),
            Stat::make('Pengeluaran Bulan Ini', 'Rp '.number_format($expenseThisMonth, 0, ',', '.'))
                ->color('danger'),
            Stat::make('Saldo Bulan Ini', 'Rp '.number_format($balanceThisMonth, 0, ',', '.'))
                ->color($balanceThisMonth >= 0 ? 'info' : 'danger'),
            Stat::make('Total Tabungan & Sisa Utang', 'Rp '.number_format($totalSavings, 0, ',', '.')
                .' / Rp '.number_format($totalDebt, 0, ',', '.'))
                ->color('warning'),
        ];
    }
}