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

    // Lo llama el lector de QR con el texto que leyó
    public function escaneado(string $texto, BuscadorService $buscador): void
    {
        $this->resetErrorBag();
        $codigo = $buscador->normalizar($texto);

        if (! preg_match('/^[A-Z]{2,5}-\d{4,9}$/', $codigo)) {
            $this->addError('codigo', 'Ese QR no es una etiqueta del inventario.');

            return;
        }

        $this->codigo = $codigo;
        $this->buscar($buscador);
    }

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