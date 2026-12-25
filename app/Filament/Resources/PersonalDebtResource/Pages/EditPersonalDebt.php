<?php

namespace App\Filament\Resources\PersonalDebtResource\Pages;

use App\Filament\Resources\PersonalDebtResource;
use Filament\Actions;
use Filament\Resources\Pages\EditRecord;

class EditPersonalDebt extends EditRecord
{
    protected static string $resource = PersonalDebtResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\DeleteAction::make(),
        ];
    }
}
