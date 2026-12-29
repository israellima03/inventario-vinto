<?php

namespace App\Filament\Widgets;

use App\Models\Ambiente;

class BienesPorAmbiente extends BienesPorGrupo
{
    protected static ?int $sort = 4;

    protected static bool $isLazy = false;

    protected function titulo(): string
    {
        return 'Bienes por ambiente';
    }

    protected function modelo(): string
    {
        return Ambiente::class;
    }

    protected function campo(): string
    {
        return 'ambienteId';
    }
}