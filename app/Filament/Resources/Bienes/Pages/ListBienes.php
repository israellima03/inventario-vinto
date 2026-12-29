<?php

namespace App\Filament\Resources\Bienes\Pages;

use App\Filament\Resources\Bienes\BienResource;
use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ListRecords;

class ListBienes extends ListRecords
{
    protected static string $resource = BienResource::class;

    protected function getHeaderActions(): array
    {
        return [
            CreateAction::make()->label('Registrar bien'),
        ];
    }
}