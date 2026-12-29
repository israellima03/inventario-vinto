<?php

namespace App\Filament\Resources\Categorias;

use App\Filament\Campos\Campo;
use App\Filament\Resources\Categorias\Pages\ManageCategorias;
use App\Models\Categoria;
use BackedEnum;
use Filament\Actions\DeleteAction;
use Filament\Actions\EditAction;
use Filament\Forms\Components\TextInput;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;
use UnitEnum;

class CategoriaResource extends Resource
{
    protected static ?string $model = Categoria::class;

    protected static ?string $modelLabel = 'categoría';

    protected static ?string $pluralModelLabel = 'categorías';

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedTag;

    protected static string|UnitEnum|null $navigationGroup = 'Organización';

    protected static ?int $navigationSort = 3;

    protected static ?string $recordTitleAttribute = 'nombre';

    public static function form(Schema $schema): Schema
    {
        return $schema->components([
            Campo::nombreUnico(Categoria::class, 'Sonido'),
            TextInput::make('prefijo')
                ->placeholder('Ej.: SON')
                ->helperText('De 2 a 5 letras. Se usa en el código: SON-0001. No se puede cambiar después.')
                ->required()
                ->minLength(2)
                ->maxLength(5)
                ->regex('/^[A-Z]+$/')
                ->notIn(['LOT'])
                ->unique(ignoreRecord: true)
                ->validationMessages([
                    'regex' => 'El prefijo solo puede tener letras, sin acentos ni ñ.',
                    'not_in' => 'LOT ya se usa para los códigos de los lotes.',
                    'unique' => 'Ya hay una categoría con ese prefijo.',
                ])
                ->mutateStateForValidationUsing(fn (?string $state): string => strtoupper(trim($state ?? '')))
                ->dehydrateStateUsing(fn (string $state): string => strtoupper(trim($state)))
                ->disabledOn('edit'),
        ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('nombre')
                    ->searchable()
                    ->sortable(),
                TextColumn::make('prefijo')
                    ->badge(),
                TextColumn::make('ultimoNumero')
                    ->label('Último número'),
            ])
            ->defaultSort('nombre')
            ->recordActions([
                EditAction::make(),
                DeleteAction::make()
                    ->hidden(fn (Categoria $record): bool => $record->bienes()->exists()),
            ]);
    }

    public static function getPages(): array
    {
        return [
            'index' => ManageCategorias::route('/'),
        ];
    }
}