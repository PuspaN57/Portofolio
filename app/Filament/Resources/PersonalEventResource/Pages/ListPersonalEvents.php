<?php

namespace App\Filament\Resources\PersonalEventResource\Pages;

use App\Filament\Resources\PersonalEventResource;
use Filament\Actions;
use Filament\Resources\Pages\ListRecords;

class ListPersonalEvents extends ListRecords
{
    protected static string $resource = PersonalEventResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\CreateAction::make(),
        ];
    }
}
