<?php

namespace App\Filament\Resources\Ministerios\Pages;

use App\Filament\Resources\Ministerios\MinisterioResource;
use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ManageRecords;

class ManageMinisterios extends ManageRecords
{
    protected static string $resource = MinisterioResource::class;

    protected function getHeaderActions(): array
    {
        return [
            CreateAction::make(),
        ];
    }
}
