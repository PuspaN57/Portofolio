<?php

namespace App\Filament\Resources\PersonalFreelanceProjectResource\Pages;

use App\Filament\Resources\PersonalFreelanceProjectResource;
use Filament\Actions;
use Filament\Resources\Pages\ListRecords;

class ListPersonalFreelanceProjects extends ListRecords
{
    protected static string $resource = PersonalFreelanceProjectResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\CreateAction::make(),
        ];
    }
}
