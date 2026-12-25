<?php

namespace App\Filament\Resources\PersonalCompetitionResource\Pages;

use App\Filament\Resources\PersonalCompetitionResource;
use Filament\Actions;
use Filament\Resources\Pages\EditRecord;

class EditPersonalCompetition extends EditRecord
{
    protected static string $resource = PersonalCompetitionResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\DeleteAction::make(),
        ];
    }
}
