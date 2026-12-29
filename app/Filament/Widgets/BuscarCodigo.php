<?php

namespace App\Filament\Widgets;

use App\Filament\Resources\Bienes\BienResource;
use App\Models\Bien;
use App\Services\BuscadorService;
use Filament\Widgets\Widget;

class BuscarCodigo extends Widget
{
    protected string $view = 'filament.widgets.buscar-codigo';

    protected static ?int $sort = 1;

    protected static bool $isLazy = false;

    protected int|string|array $columnSpan = 'full';

    public string $codigo = '';

    public function buscar(BuscadorService $buscador): void
    {
        $this->validate(
            ['codigo' => ['required', 'string', 'max:20']],
            [
                'codigo.required' => 'Escribe un código.',
                'codigo.max' => 'El código es demasiado largo.',
            ],
        );

        $resultado = $buscador->porCodigo($this->codigo);

        if (! $resultado) {
            $this->addError('codigo', 'No hay ningún bien ni lote con el código '.$buscador->normalizar($this->codigo).'.');

            return;
        }

        $this->redirect($resultado instanceof Bien
            ? BienResource::getUrl('view', ['record' => $resultado])
            : BienResource::getUrl('index', ['filters' => ['loteId' => ['value' => $resultado->id]]]));
    }
}