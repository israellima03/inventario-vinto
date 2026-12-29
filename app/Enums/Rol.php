<?php

namespace App\Enums;

use Filament\Support\Contracts\HasColor;
use Filament\Support\Contracts\HasDescription;
use Filament\Support\Contracts\HasLabel;

enum Rol: string implements HasColor, HasDescription, HasLabel
{
    case Administrador = 'administrador';
    case Encargado = 'encargado';
    case Consulta = 'consulta';

    public function getLabel(): string
    {
        return match ($this) {
            self::Administrador => 'Administrador',
            self::Encargado => 'Encargado de ministerio',
            self::Consulta => 'Solo consulta',
        };
    }

    public function getDescription(): string
    {
        return match ($this) {
            self::Administrador => 'Puede hacer todo, también crear usuarios.',
            self::Encargado => 'Ve todo el inventario. Registra y edita solo los bienes de sus ministerios.',
            self::Consulta => 'Ve el inventario, pero no cambia nada.',
        };
    }

    public function getColor(): string
    {
        return match ($this) {
            self::Administrador => 'primary',
            self::Encargado => 'success',
            self::Consulta => 'gray',
        };
    }

    /** @return array<Permiso> */
    public function permisos(): array
    {
        return match ($this) {
            self::Administrador => Permiso::cases(),
            self::Encargado => [Permiso::BienesGestionar],
            self::Consulta => [],
        };
    }
}