<?php

namespace App\Filament\Pages;

use App\Services\Personal\AnalyticsService;
use Filament\Pages\Page;

class ReportsAnalytics extends Page
{
    protected static ?string $navigationIcon = 'heroicon-o-chart-bar';
    protected static ?string $navigationGroup = 'Reports & Analytics';
    protected static ?string $navigationLabel = 'Dashboard Analytics';
    protected static ?string $title = 'Reports & Analytics';
    protected static ?int $navigationSort = 1;
    protected static string $view = 'filament.pages.reports-analytics';

    public string $period = 'month';

    public function getProductivityProperty(): array
    {
        return app(AnalyticsService::class, ['userId' => auth()->id()])
            ->productivitySummary($this->period);
    }

    public function getFinanceProperty(): array
    {
        return app(AnalyticsService::class, ['userId' => auth()->id()])
            ->financeSummary($this->period);
    }

    public function getFreelanceProperty(): array
    {
        return app(AnalyticsService::class, ['userId' => auth()->id()])
            ->freelanceSummary();
    }

    public function getSkillProperty(): array
    {
        return app(AnalyticsService::class, ['userId' => auth()->id()])
            ->skillSummary();
    }

    public function getJournalProperty(): array
    {
        return app(AnalyticsService::class, ['userId' => auth()->id()])
            ->journalSummary();
    }
}