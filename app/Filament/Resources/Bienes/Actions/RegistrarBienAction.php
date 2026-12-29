<?php

namespace App\Filament\Resources\Bienes\Actions;

use App\Filament\Resources\Bienes\Schemas\BienForm;
use App\Models\Bien;
use App\Services\BienService;
use Filament\Actions\CreateAction;
use Filament\Schemas\Schema;
use Filament\Support\Enums\Width;
use Filament\Support\Icons\Heroicon;

/**
 * Botón "Registrar bien" que abre el formulario en un cuadro.
 * Lo usan el Inicio y la lista de Bienes.
 */
class RegistrarBienAction
{
    public static function make(): CreateAction
    {
        return CreateAction::make('registrarBien')
            ->model(Bien::class)
            ->Authorize('create', Bien::class)
            ->label('Registrar bien')
            ->icon(Heroicon::Plus)
            ->modalHeading('Registrar bien')
            ->modalSubmitActionLabel('Registrar')
            ->modalWidth(Width::FourExtraLarge)
            ->schema(fn (Schema $schema): Schema => BienForm::configure($schema))
            // Al registrar otro se conservan estos datos
            ->preserveFormDataWhenCreatingAnother(['categoriaId', 'ambienteId', 'ministerioId'])
            ->using(function (array $data, CreateAction $action): Bien {
                $bienes = app(BienService::class)->registrar($data, auth()->id());

                $action->successNotificationTitle($bienes->count() === 1
                    ? "Bien registrado: {$bienes->first()->codigo}"
                    : "{$bienes->count()} bienes registrados: {$bienes->first()->codigo} a {$bienes->last()->codigo}");

                return $bienes->first();
            });
    }
}
