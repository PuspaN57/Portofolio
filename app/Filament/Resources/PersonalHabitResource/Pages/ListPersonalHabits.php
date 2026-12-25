<?php

namespace App\Filament\Resources\PersonalHabitResource\Pages;

use App\Filament\Resources\PersonalHabitResource;
use Filament\Actions;
use Filament\Resources\Pages\ListRecords;

class ListPersonalHabits extends ListRecords
{
    protected static string $resource = PersonalHabitResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\CreateAction::make(),
        ];
    }
}
