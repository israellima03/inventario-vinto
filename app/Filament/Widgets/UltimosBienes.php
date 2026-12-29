<?php

namespace App\Filament\Widgets;

use App\Filament\Resources\Bienes\BienResource;
use App\Models\Bien;
use Filament\Tables\Columns\ImageColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;
use Filament\Widgets\TableWidget;

class UltimosBienes extends TableWidget
{
    protected static ?int $sort = 5;

    protected static bool $isLazy = false;

    protected int|string|array $columnSpan = 'full';

    public function table(Table $table): Table
    {
        return $table
            ->heading('Últimos bienes registrados')
            ->query(Bien::query()->activos()->with('lote')->latest('id')->limit(5))
            ->paginated(false)
            ->emptyStateHeading('Todavía no hay bienes registrados')
            ->recordUrl(fn (Bien $record): string => BienResource::getUrl('view', ['record' => $record]))
            ->columns([
                ImageColumn::make('fotoVisible')->label('Foto')->disk('local')->visibility('private')->square(),
                TextColumn::make('codigo')->label('Código')->weight('bold'),
                TextColumn::make('nombre'),
                TextColumn::make('ambiente.nombre')->label('Ambiente'),
                TextColumn::make('ministerio.nombre')->label('Ministerio'),
                TextColumn::make('createdAt')->label('Registrado')->since(),
            ]);
    }
}