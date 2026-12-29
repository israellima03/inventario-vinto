<?php

namespace App\Filament\Resources\Ambientes;

use App\Filament\Resources\Ambientes\Pages\ManageAmbientes;
use App\Models\Ambiente;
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

class AmbienteResource extends Resource
{
    protected static ?string $model = Ambiente::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedBuildingOffice2;

    protected static string|UnitEnum|null $navigationGroup = 'Organización';

    protected static ?int $navigationSort = 1;

    protected static ?string $recordTitleAttribute = 'nombre';

    public static function form(Schema $schema): Schema
    {
        return $schema->components([
            TextInput::make('nombre')
                ->placeholder('Ej.: Templo')
                ->required()
                ->maxLength(100)
                ->unique(ignoreRecord: true),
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
                TextColumn::make('descripcion')
                    ->label('Descripción')
                    ->placeholder('-')
                    ->limit(50),
                IconColumn::make('activo')
                    ->boolean(),
            ])
            ->defaultSort('nombre')
            ->recordActions([
                EditAction::make(),
                DeleteAction::make()
                    ->hidden(fn (Ambiente $record): bool => $record->bienes()->exists()),
            ]);
    }

    public static function getPages(): array
    {
        return [
            'index' => ManageAmbientes::route('/'),
        ];
    }
}