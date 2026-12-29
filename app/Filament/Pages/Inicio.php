<?php

namespace App\Filament\Pages;

use App\Filament\Resources\Bienes\BienResource;
use Filament\Actions\Action;
use Filament\Pages\Dashboard;
use Filament\Support\Icons\Heroicon;

class Inicio extends Dashboard
{
    protected static ?string $title = 'Inicio';

    protected static ?string $navigationLabel = 'Inicio';

    protected function getHeaderActions(): array
    {
        return [
            Action::make('registrarBien')
                ->label('Registrar bien')
                ->icon(Heroicon::Plus)
                ->url(BienResource::getUrl('create')),
        ];
    }

    // Una columna en el celular, dos en la computadora
    public function getColumns(): int|array
    {
        return ['default' => 1, 'lg' => 2];
    }
}