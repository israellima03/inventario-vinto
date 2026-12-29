<?php

namespace App\Enums;

use Filament\Support\Contracts\HasColor;
use Filament\Support\Contracts\HasLabel;

enum SituacionBien: string implements HasColor, HasLabel
{
    case Activo = 'activo';
    case Baja = 'baja';

    public function getLabel(): string
    {
        return match ($this) {
            self::Activo => 'Activo',
            self::Baja => 'Dado de baja',
        };
    }

    public function getColor(): string
    {
        return match ($this) {
            self::Activo => 'success',
            self::Baja => 'danger',
        };
    }
}