<?php

namespace App\Filament\Resources\PersonalSkillResource\Pages;

use App\Filament\Resources\PersonalSkillResource;
use Filament\Actions;
use Filament\Resources\Pages\EditRecord;

class EditPersonalSkill extends EditRecord
{
    protected static string $resource = PersonalSkillResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\DeleteAction::make(),
        ];
    }
}
