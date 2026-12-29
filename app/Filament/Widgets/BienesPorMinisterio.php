<?php

namespace App\Filament\Widgets;

use App\Models\Ministerio;

class BienesPorMinisterio extends BienesPorGrupo
{
    protected static ?int $sort = 3;

    protected static bool $isLazy = false;

    protected function titulo(): string
    {
        return 'Bienes por ministerio';
    }

    protected function modelo(): string
    {
        return Ministerio::class;
    }

    protected function campo(): string
    {
        return 'ministerioId';
    }
}