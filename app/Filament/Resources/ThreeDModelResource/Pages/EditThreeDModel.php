<?php

namespace App\Filament\Resources\ThreeDModelResource\Pages;

use App\Filament\Resources\ThreeDModelResource;
use Filament\Resources\Pages\EditRecord;

class EditThreeDModel extends EditRecord
{
    protected static string $resource = ThreeDModelResource::class;

    protected function getHeaderActions(): array
    {
        return [\Filament\Actions\DeleteAction::make()];
    }
}
