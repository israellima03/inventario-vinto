<?php

namespace App\Filament\Resources\Bienes\Pages;

use App\Filament\Resources\Bienes\BienResource;
use Filament\Actions\ViewAction;
use Filament\Resources\Pages\EditRecord;

class EditBien extends EditRecord
{
    protected static string $resource = BienResource::class;

    protected function getHeaderActions(): array
    {
        return [
            ViewAction::make(),
        ];
    }

    protected function getRedirectUrl(): string
    {
        return BienResource::getUrl('view', ['record' => $this->getRecord()]);
    }
}