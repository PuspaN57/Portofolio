<?php

namespace App\Filament\Resources\PersonalTransactionCategoryResource\Pages;

use App\Filament\Resources\PersonalTransactionCategoryResource;
use Filament\Actions;
use Filament\Resources\Pages\EditRecord;

class EditPersonalTransactionCategory extends EditRecord
{
    protected static string $resource = PersonalTransactionCategoryResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\DeleteAction::make(),
        ];
    }
}
