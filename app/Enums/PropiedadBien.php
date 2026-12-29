<?php

namespace App\Enums;

use Filament\Support\Contracts\HasLabel;

enum PropiedadBien: string implements HasLabel
{
    case Propio = 'propio';
    case Prestado = 'prestado';
    case Alquilado = 'alquilado';
    case Personal = 'personal';

    public function getLabel(): string
    {
        return match ($this) {
            self::Propio => 'Propio',
            self::Prestado => 'Prestado',
            self::Alquilado => 'Alquilado',
            self::Personal => 'Personal',
        };
    }
}