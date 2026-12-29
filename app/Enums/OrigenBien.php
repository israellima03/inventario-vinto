<?php

namespace App\Enums;

use Filament\Support\Contracts\HasLabel;

enum OrigenBien: string implements HasLabel
{
    case Compra = 'compra';
    case Donacion = 'donacion';
    case Otro = 'otro';
    case Desconocido = 'desconocido';

    public function getLabel(): string
    {
        return match ($this) {
            self::Compra => 'Compra',
            self::Donacion => 'Donación',
            self::Otro => 'Otro',
            self::Desconocido => 'Desconocido',
        };
    }
}