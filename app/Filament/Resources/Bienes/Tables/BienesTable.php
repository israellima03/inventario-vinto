<?php

namespace App\Filament\Resources\Bienes\Tables;

use App\Enums\EstadoConservacion;
use App\Enums\SituacionBien;
use App\Models\Bien;
use Filament\Actions\DeleteAction;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Actions\ViewAction;
use Filament\Support\Enums\Width;
use Filament\Tables\Columns\CheckboxColumn;
use Filament\Tables\Columns\ImageColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\Filter;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Filters\TernaryFilter;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Filament\Actions\BulkAction;
use Filament\Support\Icons\Heroicon;
use Illuminate\Database\Eloquent\Collection;

class BienesTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->columns([
                ImageColumn::make('fotoUrl')
                    ->label('Foto')
                    ->square(),
                TextColumn::make('codigo')
                    ->label('Código')
                    ->weight('bold')
                    ->searchable()
                    ->sortable(),
                TextColumn::make('nombre')
                    ->description(fn ($record): ?string => $record->lote?->nombre)
                    ->searchable()
                    ->sortable(),
                TextColumn::make('ambiente.nombre')
                    ->label('Ambiente')
                    ->sortable(),
                TextColumn::make('ministerio.nombre')
                    ->label('Ministerio')
                    ->sortable(),
                TextColumn::make('cantidad')
                    ->alignCenter(),
                TextColumn::make('estado')
                    ->badge(),
                CheckboxColumn::make('etiquetaImpresa')
                    ->label('Etiqueta impresa')
                    ->alignCenter()
                    // Solo la marca quien puede editar el bien
                    ->disabled(fn (Bien $record): bool => ! auth()->user()->can('update', $record)),
            ])
            ->defaultSort('codigo')
            ->searchPlaceholder('Nombre o código')
            ->filters([
                SelectFilter::make('categoriaId')->label('Categoría')->relationship('categoria', 'nombre')->preload(),
                SelectFilter::make('ambienteId')->label('Ambiente')->relationship('ambiente', 'nombre')->preload(),
                SelectFilter::make('ministerioId')->label('Ministerio')->relationship('ministerio', 'nombre')->preload(),
                SelectFilter::make('loteId')->label('Lote')->relationship('lote', 'nombre')->searchable()->preload(),
                SelectFilter::make('estado')->options(EstadoConservacion::class),
                SelectFilter::make('situacion')->label('Situación')->options(SituacionBien::class)->default(SituacionBien::Activo->value),
                TernaryFilter::make('etiquetaImpresa')
                    ->label('Etiqueta')
                    ->placeholder('Todas')
                    ->trueLabel('Impresas')
                    ->falseLabel('Por imprimir'),
                Filter::make('sinFoto')->label('Sin foto')->toggle()->query(fn (Builder $query) => $query->sinFoto()),
            ])
            ->toolbarActions([
                BulkAction::make('imprimirEtiquetas')
                    ->label('Imprimir etiquetas')
                    ->icon(Heroicon::OutlinedQrCode)
                    ->action(fn (Collection $records) => redirect()->route('filament.admin.etiquetas.imprimir', [
                        'ids' => implode(',', $records->modelKeys()),
                    ])),
                BulkAction::make('marcarImpresas')
                    ->label('Marcar como impresas')
                    ->icon(Heroicon::OutlinedCheckCircle)
                    ->color('success')
                    ->authorize('create', Bien::class)
                    ->requiresConfirmation()
                    ->modalDescription('Hazlo cuando las etiquetas ya salieron bien de la impresora.')
                    ->action(function (Collection $records): void {
                        $records
                            ->filter(fn (Bien $bien): bool => auth()->user()->can('update', $bien))
                            ->each(fn (Bien $bien) => $bien->forceFill(['etiquetaImpresa' => true])->save());
                    })
                    ->successNotificationTitle('Etiquetas marcadas como impresas')
                    ->deselectRecordsAfterCompletion(),
                DeleteBulkAction::make()
                    ->label('Eliminar')
                    ->authorizeIndividualRecords('delete')
                    ->modalHeading('Eliminar los bienes seleccionados')
                    ->modalDescription('Úsalo solo si se registraron por error. No se pueden recuperar.'),
            ])
            // Límite para que la dirección de la hoja no sea demasiado larga
            ->maxSelectableRecords(500)
            ->recordActions([
                ViewAction::make(),
                EditAction::make()->modalWidth(Width::FourExtraLarge),
                DeleteAction::make()
                    ->label('Eliminar')
                    ->modalHeading(fn ($record): string => "Eliminar {$record->codigo} - {$record->nombre}")
                    ->modalDescription('Úsalo solo si se registró por error. No se puede recuperar.'),
            ]);
    }
}
