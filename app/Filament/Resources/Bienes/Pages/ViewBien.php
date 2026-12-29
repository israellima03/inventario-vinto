<?php

namespace App\Filament\Resources\Bienes\Pages;

use App\Filament\Resources\Bienes\BienResource;
use Filament\Actions\EditAction;
use Filament\Resources\Pages\ViewRecord;
use Filament\Support\Enums\Width;

class ViewBien extends ViewRecord
{
    protected static string $resource = BienResource::class;

    protected function getHeaderActions(): array
    {
        return [
            EditAction::make()->modalWidth(Width::FourExtraLarge),
        ];
    }
}
