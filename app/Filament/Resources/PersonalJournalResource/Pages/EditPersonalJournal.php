<?php

namespace App\Filament\Resources\PersonalJournalResource\Pages;

use App\Filament\Resources\PersonalJournalResource;
use Filament\Actions;
use Filament\Resources\Pages\EditRecord;

class EditPersonalJournal extends EditRecord
{
    protected static string $resource = PersonalJournalResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\DeleteAction::make(),
        ];
    }
}
