<?php

namespace App\Filament\Resources\PersonalFreelanceProjectResource\Pages;

use App\Filament\Resources\PersonalFreelanceProjectResource;
use Filament\Actions;
use Filament\Resources\Pages\EditRecord;

class EditPersonalFreelanceProject extends EditRecord
{
    protected static string $resource = PersonalFreelanceProjectResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\DeleteAction::make(),
        ];
    }
}
