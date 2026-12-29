<?php

namespace App\Filament\Resources\Bienes\Pages;

use App\Filament\Resources\Bienes\Actions\ExportarBienesAction;
use App\Filament\Resources\Bienes\Actions\RegistrarBienAction;
use App\Filament\Resources\Bienes\BienResource;
use Filament\Resources\Pages\ListRecords;

class ListBienes extends ListRecords
{
    protected static string $resource = BienResource::class;

    protected function getHeaderActions(): array
    {
        return [
            ExportarBienesAction::make(),
            RegistrarBienAction::make(),
        ];
    }
}
