<?php

namespace App\Filament\Resources\PersonalGoalResource\Pages;

use App\Filament\Resources\PersonalGoalResource;
use Filament\Actions;
use Filament\Resources\Pages\EditRecord;

class EditPersonalGoal extends EditRecord
{
    protected static string $resource = PersonalGoalResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\DeleteAction::make(),
        ];
    }
}
