<?php

namespace App\Filament\Resources\Bienes\Actions;

use App\Services\ExportarBienesService;
use Filament\Actions\Action;
use Filament\Actions\ActionGroup;
use Filament\Notifications\Notification;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Contracts\HasTable;

/**
 * Botón "Exportar" de la lista de Bienes.
 * Exporta lo que se está viendo: respeta los filtros y la búsqueda.
 */
class ExportarBienesAction
{
    public static function make(): ActionGroup
    {
        return ActionGroup::make([
            Action::make('exportarPdf')
                ->label('PDF para imprimir')
                ->icon(Heroicon::OutlinedDocumentText)
                ->action(function (HasTable $livewire, ExportarBienesService $exportador) {
                    $bienes = $livewire->getFilteredSortedTableQuery();
                    $maximo = config('iglesia.pdf.maximoBienes');

                    if ($bienes->count() > $maximo) {
                        Notification::make()
                            ->warning()
                            ->title("El PDF admite hasta {$maximo} bienes")
                            ->body('Usa los filtros para sacar una parte, o descarga el Excel.')
                            ->send();

                        return null;
                    }

                    $pdf = $exportador->pdf($bienes);

                    return response()->streamDownload(fn () => print ($pdf), self::nombre('pdf'));
                }),
            Action::make('exportarExcel')
                ->label('Excel con todos los datos')
                ->icon(Heroicon::OutlinedTableCells)
                ->action(function (HasTable $livewire, ExportarBienesService $exportador) {
                    $ruta = $exportador->excel($livewire->getFilteredSortedTableQuery());

                    return response()->download($ruta, self::nombre('xlsx'))->deleteFileAfterSend();
                }),
        ])
            ->label('Exportar')
            ->icon(Heroicon::OutlinedArrowDownTray)
            ->color('gray')
            ->button();
    }

    private static function nombre(string $extension): string
    {
        return 'bienes-'.now()->format('Y-m-d').'.'.$extension;
    }
}
