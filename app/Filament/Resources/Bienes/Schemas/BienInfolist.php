<?php

namespace App\Filament\Resources\Bienes\Schemas;

use Filament\Infolists\Components\ImageEntry;
use Filament\Infolists\Components\TextEntry;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;

class BienInfolist
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->columns(1)
            ->components([
                Section::make()
                    ->columns(['default' => 1, 'md' => 3])
                    ->schema([
                        ImageEntry::make('fotoVisible')
                            ->label('Foto')
                            ->disk('local')
                            ->visibility('private')
                            ->imageHeight(220)
                            ->placeholder('Sin foto')
                            ->columnSpanFull(),
                        TextEntry::make('codigo')->label('Código')->weight('bold')->copyable(),
                        TextEntry::make('nombre'),
                        TextEntry::make('estado')->badge(),
                        TextEntry::make('ambiente.nombre')->label('Ambiente'),
                        TextEntry::make('ministerio.nombre')->label('Ministerio'),
                        TextEntry::make('cantidad'),
                        TextEntry::make('categoria.nombre')->label('Categoría'),
                        TextEntry::make('lote.nombre')->label('Lote')->placeholder('-'),
                        TextEntry::make('situacion')->label('Situación')->badge(),
                        TextEntry::make('descripcion')->label('Descripción')->placeholder('-')->columnSpanFull(),
                    ]),

                Section::make('Más datos')
                    ->columns(['default' => 1, 'md' => 3])
                    ->collapsible()
                    ->schema([
                        TextEntry::make('marca')->placeholder('-'),
                        TextEntry::make('modelo')->placeholder('-'),
                        TextEntry::make('numeroSerie')->label('Número de serie')->placeholder('-'),
                        TextEntry::make('propiedad')->label('¿De quién es?'),
                        TextEntry::make('propietario')->placeholder('-'),
                        TextEntry::make('origen'),
                        TextEntry::make('fechaAdquisicion')->label('Fecha de adquisición')->date('d/m/Y')->placeholder('-'),
                        TextEntry::make('registrador.name')->label('Registrado por'),
                        TextEntry::make('createdAt')->label('Registrado el')->dateTime('d/m/Y H:i'),
                        TextEntry::make('observaciones')->placeholder('-')->columnSpanFull(),
                    ]),
            ]);
    }
}