<?php

namespace App\Filament\Resources\ExperienceAlbumResource\Pages;

use App\Filament\Resources\ExperienceAlbumResource;
use Filament\Actions;
use Filament\Resources\Pages\ListRecords;

class ListExperienceAlbums extends ListRecords
{
    protected static string $resource = ExperienceAlbumResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\CreateAction::make(),
        ];
    }
}
