<?php

namespace App\Filament\Resources\Bienes\Pages;

use App\Filament\Resources\Bienes\BienResource;
use Filament\Actions\EditAction;
use Filament\Resources\Pages\ViewRecord;
use Filament\Support\Enums\Width;
use App\Models\Bien;
use Filament\Actions\Action;
use Filament\Support\Icons\Heroicon;

class ViewBien extends ViewRecord
{
    protected static string $resource = BienResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Action::make('imprimirEtiqueta')
                ->label('Imprimir etiqueta')
                ->icon(Heroicon::OutlinedQrCode)
                ->color('gray')
                ->url(fn (Bien $record): string => route('filament.admin.etiquetas.imprimir', ['ids' => $record->id])),
            EditAction::make()->modalWidth(Width::FourExtraLarge),
        ];
    }
}
