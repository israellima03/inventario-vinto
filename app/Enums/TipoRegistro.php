<?php

namespace App\Enums;

use Filament\Support\Contracts\HasLabel;

enum TipoRegistro: string implements HasLabel
{
    case Unidad = 'unidad';
    case Cantidad = 'cantidad';

    public function getLabel(): string
    {
        return match ($this) {
            self::Unidad => 'Uno por uno',
            self::Cantidad => 'Por cantidad',
        };
    }
}