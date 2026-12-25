<?php

namespace App\Filament\Resources\PersonalTransactionCategoryResource\Pages;

use App\Filament\Resources\PersonalTransactionCategoryResource;
use Filament\Actions;
use Filament\Resources\Pages\ListRecords;

class ListPersonalTransactionCategories extends ListRecords
{
    protected static string $resource = PersonalTransactionCategoryResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\CreateAction::make(),
        ];
    }
}
