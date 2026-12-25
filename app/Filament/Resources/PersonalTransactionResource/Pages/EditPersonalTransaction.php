<?php

namespace App\Filament\Resources\PersonalTransactionResource\Pages;

use App\Filament\Resources\PersonalTransactionResource;
use Filament\Actions;
use Filament\Resources\Pages\EditRecord;

class EditPersonalTransaction extends EditRecord
{
    protected static string $resource = PersonalTransactionResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\DeleteAction::make(),
        ];
    }
}
