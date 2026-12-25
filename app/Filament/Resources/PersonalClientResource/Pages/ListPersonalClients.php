<?php

namespace App\Filament\Resources\PersonalClientResource\Pages;

use App\Filament\Resources\PersonalClientResource;
use Filament\Actions;
use Filament\Resources\Pages\ListRecords;

class ListPersonalClients extends ListRecords
{
    protected static string $resource = PersonalClientResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\CreateAction::make(),
        ];
    }
}
