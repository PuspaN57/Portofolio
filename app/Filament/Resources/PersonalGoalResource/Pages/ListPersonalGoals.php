<?php

namespace App\Filament\Resources\PersonalGoalResource\Pages;

use App\Filament\Resources\PersonalGoalResource;
use Filament\Actions;
use Filament\Resources\Pages\ListRecords;

class ListPersonalGoals extends ListRecords
{
    protected static string $resource = PersonalGoalResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\CreateAction::make(),
        ];
    }
}
