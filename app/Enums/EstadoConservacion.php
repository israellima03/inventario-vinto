<?php

namespace App\Enums;

use Filament\Support\Contracts\HasColor;
use Filament\Support\Contracts\HasLabel;

enum EstadoConservacion: string implements HasColor, HasLabel
{
    case Nuevo = 'nuevo';
    case Bueno = 'bueno';
    case Regular = 'regular';
    case Malo = 'malo';

    public function getLabel(): string
    {
        return match ($this) {
            self::Nuevo => 'Nuevo',
            self::Bueno => 'Bueno',
            self::Regular => 'Regular',
            self::Malo => 'Malo',
        };
    }

    public function getColor(): string
    {
        return match ($this) {
            self::Nuevo => 'info',
            self::Bueno => 'success',
            self::Regular => 'warning',
            self::Malo => 'danger',
        };
    }
}