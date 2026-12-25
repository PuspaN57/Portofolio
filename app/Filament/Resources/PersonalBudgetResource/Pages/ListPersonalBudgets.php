<?php

namespace App\Filament\Resources\PersonalBudgetResource\Pages;

use App\Filament\Resources\PersonalBudgetResource;
use Filament\Actions;
use Filament\Resources\Pages\ListRecords;

class ListPersonalBudgets extends ListRecords
{
    protected static string $resource = PersonalBudgetResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\CreateAction::make(),
        ];
    }
}
