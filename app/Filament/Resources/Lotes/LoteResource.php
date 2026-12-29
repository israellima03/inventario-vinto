<?php

namespace App\Filament\Resources\Lotes;

use App\Enums\SituacionBien;
use App\Filament\Campos\Campo;
use App\Filament\Resources\Bienes\BienResource;
use App\Filament\Resources\Lotes\Pages\ManageLotes;
use App\Models\Lote;
use BackedEnum;
use Filament\Actions\Action;
use Filament\Actions\DeleteAction;
use Filament\Actions\EditAction;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Columns\ImageColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use UnitEnum;

class LoteResource extends Resource
{
    protected static ?string $model = Lote::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedSquare3Stack3d;

    protected static string|UnitEnum|null $navigationGroup = 'Inventario';

    protected static ?int $navigationSort = 2;

    protected static ?string $recordTitleAttribute = 'nombre';

    public static function form(Schema $schema): Schema
    {
        return $schema->components([
            Campo::nombreUnico(Lote::class, 'Sillas negras', 150)
                ->columnSpanFull(),
            Campo::texto('descripcion', 'Descripción'),
            Campo::foto('lotes')
                ->label('Foto del grupo'),
        ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                ImageColumn::make('foto')
                    ->disk('local')
                    ->visibility('private')
                    ->square(),
                TextColumn::make('codigo')
                    ->label('Código')
                    ->searchable()
                    ->sortable(),
                TextColumn::make('nombre')
                    ->searchable()
                    ->sortable(),
                TextColumn::make('bienes_sum_cantidad')
                    ->label('Cantidad')
                    ->sum([
                        'bienes' => fn (Builder $query) => $query->where('situacion', SituacionBien::Activo),
                    ], 'cantidad')
                    ->default(0),
            ])
            ->defaultSort('codigo')
            ->recordActions([
                Action::make('verBienes')
                    ->label('Ver bienes')
                    ->icon(Heroicon::OutlinedEye)
                    ->url(fn (Lote $record): string => BienResource::getUrl('index', [
                        'filters' => ['loteId' => ['value' => $record->id]],
                    ])),
                EditAction::make(),
                Action::make('imprimirEtiquetas')
                    ->label('Etiquetas')
                    ->icon(Heroicon::OutlinedQrCode)
                    ->visible(fn (Lote $record): bool => $record->bienes_sum_cantidad > 0)
                    ->url(fn (Lote $record): string => route('filament.admin.etiquetas.imprimir', ['loteId' => $record->id])),
                DeleteAction::make()
                    ->hidden(fn (Lote $record): bool => $record->bienes()->exists()),
            ]);
    }

    public static function getPages(): array
    {
        return [
            'index' => ManageLotes::route('/'),
        ];
    }
}
