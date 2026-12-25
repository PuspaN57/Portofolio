<?php

namespace App\Filament\Resources\PersonalSavingsGoalResource\Pages;

use App\Filament\Resources\PersonalSavingsGoalResource;
use Filament\Actions;
use Filament\Resources\Pages\EditRecord;

class EditPersonalSavingsGoal extends EditRecord
{
    protected static string $resource = PersonalSavingsGoalResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\DeleteAction::make(),
        ];
    }
}
