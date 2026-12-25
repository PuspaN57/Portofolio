<?php

namespace App\Filament\Resources\PersonalClientResource\Pages;

use App\Filament\Resources\PersonalClientResource;
use Filament\Actions;
use Filament\Resources\Pages\EditRecord;

class EditPersonalClient extends EditRecord
{
    protected static string $resource = PersonalClientResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\DeleteAction::make(),
        ];
    }
}
