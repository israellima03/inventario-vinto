<?php

namespace App\Filament\Resources\Ambientes\Pages;

use App\Filament\Resources\Ambientes\AmbienteResource;
use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ManageRecords;

class ManageAmbientes extends ManageRecords
{
    protected static string $resource = AmbienteResource::class;

    protected function getHeaderActions(): array
    {
        return [
            CreateAction::make(),
        ];
    }
}
