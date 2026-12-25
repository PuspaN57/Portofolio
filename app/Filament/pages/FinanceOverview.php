<?php

namespace App\Filament\Pages;

use App\Models\Personal\PersonalSavingsGoal;
use App\Models\Personal\PersonalTransaction;
use Filament\Pages\Page;
use Illuminate\Support\Collection;

class FinanceOverview extends Page
{
    protected static ?string $navigationIcon = 'heroicon-o-presentation-chart-line';
    protected static ?string $navigationGroup = 'Personal Finance';
    protected static ?string $navigationLabel = 'Finance Overview';

    protected static string $view = 'filament.pages.finance-overview';

    // Sesuaikan dengan kolom dan nilai di tabel transaksi kamu
    private const DATE_COLUMN = 'transaction_date';
    private const TYPE_COLUMN = 'type';
    private const AMOUNT_COLUMN = 'amount';
    private const INCOME_VALUE = 'income';
    private const EXPENSE_VALUE = 'expense';

    // Dipanggil di Blade sebagai $this->monthlySummary
    public function getMonthlySummaryProperty(): Collection
    {
        return collect(range(5, 0))->map(function (int $i) {
            $month = now()->startOfMonth()->subMonths($i);

            $query = PersonalTransaction::query()
                ->whereYear(self::DATE_COLUMN, $month->year)
                ->whereMonth(self::DATE_COLUMN, $month->month);

            $income = (float) (clone $query)
                ->where(self::TYPE_COLUMN, self::INCOME_VALUE)
                ->sum(self::AMOUNT_COLUMN);

            $expense = (float) (clone $query)
                ->where(self::TYPE_COLUMN, self::EXPENSE_VALUE)
                ->sum(self::AMOUNT_COLUMN);

            return [
                'month' => $month->translatedFormat('F Y'),
                'income' => $income,
                'expense' => $expense,
                'balance' => $income - $expense,
            ];
        });
    }

    // Dipanggil di Blade sebagai $this->savingsProgress
    public function getSavingsProgressProperty(): Collection
    {
        return PersonalSavingsGoal::query()
            ->where('status', '!=', 'cancelled')
            ->latest()
            ->get();
    }
}
