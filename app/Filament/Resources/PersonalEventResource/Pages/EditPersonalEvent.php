<?php

namespace App\Filament\Resources\PersonalEventResource\Pages;

use App\Filament\Resources\PersonalEventResource;
use Filament\Actions;
use Filament\Resources\Pages\EditRecord;

class EditPersonalEvent extends EditRecord
{
    protected static string $resource = PersonalEventResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\DeleteAction::make(),
        ];
    }
}
