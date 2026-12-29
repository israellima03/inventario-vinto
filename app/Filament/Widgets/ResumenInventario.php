<?php

namespace App\Filament\Widgets;

use App\Enums\EstadoConservacion;
use App\Enums\SituacionBien;
use App\Filament\Resources\Bienes\BienResource;
use App\Models\Bien;
use Filament\Widgets\StatsOverviewWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;
use Illuminate\Support\Number;

class ResumenInventario extends StatsOverviewWidget
{
    protected static ?int $sort = 2;

    protected static bool $isLazy = false;

    protected int|string|array $columnSpan = 'full';

    protected int|array|null $columns = ['default' => 2, 'lg' => 4];

    protected function getStats(): array
    {
        $malos = Bien::activos()->where('estado', EstadoConservacion::Malo)->count();
        $sinFoto = Bien::activos()->sinFoto()->count();

        return [
            Stat::make('Bienes', $this->numero(Bien::activos()->count()))
                ->description('Con código propio')
                ->url($this->enlace()),
            Stat::make('Unidades', $this->numero((int) Bien::activos()->sum('cantidad')))
                ->description('Contando cada pieza'),
            Stat::make('En mal estado', $this->numero($malos))
                ->description($malos ? 'Ver cuáles son' : 'Todo en orden')
                ->color($malos ? 'danger' : 'gray')
                ->url($this->enlace(['estado' => ['value' => EstadoConservacion::Malo->value]])),
            Stat::make('Sin foto', $this->numero($sinFoto))
                ->description($sinFoto ? 'Falta tomarles foto' : 'Todos tienen foto')
                ->url($this->enlace(['sinFoto' => ['isActive' => true]])),
        ];
    }

    private function numero(int $valor): string
    {
        return Number::format($valor, locale: 'es_BO');
    }

    private function enlace(array $filtros = []): string
    {
        return BienResource::getUrl('index', ['filters' => [
            'situacion' => ['value' => SituacionBien::Activo->value],
            ...$filtros,
        ]]);
    }
}