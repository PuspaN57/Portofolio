<?php

namespace App\Filament\Resources\PersonalTransactionResource\Pages;

use App\Filament\Resources\PersonalTransactionResource;
use Filament\Actions;
use Filament\Resources\Pages\CreateRecord;

class CreatePersonalTransaction extends CreateRecord
{
    protected static string $resource = PersonalTransactionResource::class;
}
