<?php

namespace App\Filament\Widgets;

use App\Filament\Resources\Bienes\BienResource;
use App\Filament\Resources\Bienes\Schemas\BienInfolist;
use App\Models\Bien;
use App\Services\BuscadorService;
use Filament\Actions\Action;
use Filament\Actions\Concerns\InteractsWithActions;
use Filament\Actions\Contracts\HasActions;
use Filament\Schemas\Concerns\InteractsWithSchemas;
use Filament\Schemas\Contracts\HasSchemas;
use Filament\Schemas\Schema;
use Filament\Support\Enums\Width;
use Filament\Support\Icons\Heroicon;
use Filament\Widgets\Widget;

class BuscarCodigo extends Widget implements HasActions, HasSchemas
{
    use InteractsWithActions;
    use InteractsWithSchemas;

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

        // Un bien muestra sus datos aquí mismo, en un cuadro
        if ($resultado instanceof Bien) {
            $this->codigo = '';
            $this->mountAction('verBien', ['id' => $resultado->id]);

            return;
        }

        // Un lote abre la lista de sus bienes
        $this->redirect(BienResource::getUrl('index', ['filters' => ['loteId' => ['value' => $resultado->id]]]));
    }

    // El cuadro con los datos del bien
    public function verBienAction(): Action
    {
        return Action::make('verBien')
            ->record(fn (array $arguments): ?Bien => Bien::with('lote')->find($arguments['id'] ?? null))
            ->modalHeading(fn (?Bien $record): string => "{$record?->codigo} · {$record?->nombre}")
            ->modalWidth(Width::ThreeExtraLarge)
            ->stickyModalHeader()
            ->stickyModalFooter()
            ->schema(fn (Schema $schema): Schema => BienInfolist::configure($schema))
            ->modalSubmitAction(false)
            ->modalCancelActionLabel('Cerrar')
            ->extraModalFooterActions([
                Action::make('escanearOtro')
                    ->label('Escanear otro')
                    ->icon(Heroicon::OutlinedQrCode)
                    ->action(fn () => $this->dispatch('escanear-otro'))
                    ->cancelParentActions(),
                Action::make('abrirFicha')
                    ->label('Abrir ficha')
                    ->color('gray')
                    ->url(fn (?Bien $record): ?string => $record ? BienResource::getUrl('view', ['record' => $record]) : null),
            ]);
    }
}
