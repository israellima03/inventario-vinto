<?php

namespace App\Filament\Resources\Ministerios;

use App\Filament\Resources\Ministerios\Pages\ManageMinisterios;
use App\Models\Ministerio;
use BackedEnum;
use Filament\Actions\DeleteAction;
use Filament\Actions\EditAction;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Columns\IconColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;
use UnitEnum;

class MinisterioResource extends Resource
{
    protected static ?string $model = Ministerio::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedUserGroup;

    protected static string|UnitEnum|null $navigationGroup = 'Organización';

    protected static ?int $navigationSort = 2;

    protected static ?string $recordTitleAttribute = 'nombre';

    public static function form(Schema $schema): Schema
    {
        return $schema->components([
            TextInput::make('nombre')
                ->placeholder('Ej.: Alabanza')
                ->required()
                ->maxLength(100)
                ->unique(ignoreRecord: true),
            TextInput::make('encargadoNombre')
                ->label('Nombre del encargado')
                ->maxLength(120),
            TextInput::make('encargadoTelefono')
                ->label('Teléfono del encargado')
                ->tel()
                ->maxLength(30),
            Textarea::make('descripcion')
                ->label('Descripción')
                ->columnSpanFull(),
            Toggle::make('activo')
                ->default(true),
        ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('nombre')
                    ->searchable()
                    ->sortable(),
                TextColumn::make('encargadoNombre')
                    ->label('Encargado')
                    ->placeholder('-')
                    ->searchable(),
                TextColumn::make('encargadoTelefono')
                    ->label('Teléfono')
                    ->placeholder('-'),
                IconColumn::make('activo')
                    ->boolean(),
            ])
            ->defaultSort('nombre')
            ->recordActions([
                EditAction::make(),
                DeleteAction::make()
                    ->hidden(fn (Ministerio $record): bool => $record->bienes()->exists()),
            ]);
    }

    public static function getPages(): array
    {
        return [
            'index' => ManageMinisterios::route('/'),
        ];
    }
}