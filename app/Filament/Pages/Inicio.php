<?php

namespace App\Filament\Pages;

use App\Filament\Resources\Bienes\Actions\RegistrarBienAction;
use App\Filament\Resources\Bienes\BienResource;
use Filament\Pages\Dashboard;

class Inicio extends Dashboard
{
    protected static ?string $title = 'Inicio';

    protected static ?string $navigationLabel = 'Inicio';

    protected function getHeaderActions(): array
    {
        return [
            RegistrarBienAction::make()
                ->successRedirectUrl(BienResource::getUrl('index')),
        ];
    }

    // Una columna en el celular, dos en la computadora
    public function getColumns(): int|array
    {
        return ['default' => 1, 'lg' => 2];
    }
}
