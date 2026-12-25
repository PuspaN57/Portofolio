<?php

namespace App\Filament\Resources\PersonalJobApplicationResource\Pages;

use App\Filament\Resources\PersonalJobApplicationResource;
use Filament\Actions;
use Filament\Resources\Pages\ListRecords;

class ListPersonalJobApplications extends ListRecords
{
    protected static string $resource = PersonalJobApplicationResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\CreateAction::make(),
        ];
    }
}
