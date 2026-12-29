<?php

namespace App\Filament\Widgets;

use App\Enums\SituacionBien;
use App\Filament\Resources\Bienes\BienResource;
use Filament\Widgets\Widget;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;

/**
 * Lista con barras. La usan BienesPorMinisterio y BienesPorAmbiente.
 */
abstract class BienesPorGrupo extends Widget
{
    protected string $view = 'filament.widgets.bienes-por-grupo';

    abstract protected function titulo(): string;

    /** @return class-string<Model> */
    abstract protected function modelo(): string;

    /** Campo de la tabla bienes por el que se agrupa */
    abstract protected function campo(): string;

    protected function getViewData(): array
    {
        $activos = fn (Builder $query) => $query->where('situacion', SituacionBien::Activo);

        $grupos = $this->modelo()::query()
            ->withCount(['bienes as totalBienes' => $activos])
            ->withSum(['bienes as totalUnidades' => $activos], 'cantidad')
            ->orderByDesc('totalBienes')
            ->orderBy('nombre')
            ->get()
            // Un grupo inactivo solo aparece si todavía tiene bienes
            ->filter(fn (Model $grupo): bool => $grupo->activo || $grupo->totalBienes > 0);

        $mayor = max(1, (int) $grupos->max('totalBienes'));

        return [
            'titulo' => $this->titulo(),
            'filas' => $grupos->map(fn (Model $grupo): array => [
                'nombre' => $grupo->nombre,
                'bienes' => (int) $grupo->totalBienes,
                'unidades' => (int) $grupo->totalUnidades,
                'porcentaje' => round($grupo->totalBienes / $mayor * 100, 1),
                'url' => BienResource::getUrl('index', ['filters' => [
                    'situacion' => ['value' => SituacionBien::Activo->value],
                    $this->campo() => ['value' => $grupo->id],
                ]]),
            ]),
        ];
    }
}