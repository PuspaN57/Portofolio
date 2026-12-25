<?php

namespace App\Filament\Resources\PersonalJobApplicationResource\Pages;

use App\Filament\Resources\PersonalJobApplicationResource;
use Filament\Actions;
use Filament\Resources\Pages\EditRecord;

class EditPersonalJobApplication extends EditRecord
{
    protected static string $resource = PersonalJobApplicationResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\DeleteAction::make(),
        ];
    }
}
