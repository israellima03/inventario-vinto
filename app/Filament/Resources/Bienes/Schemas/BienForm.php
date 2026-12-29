<?php

namespace App\Filament\Resources\Bienes\Schemas;

use App\Enums\EstadoConservacion;
use App\Enums\OrigenBien;
use App\Enums\PropiedadBien;
use App\Enums\TipoRegistro;
use App\Models\Bien;
use Filament\Forms\Components\DatePicker;
use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\Radio;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Components\Utilities\Get;
use Filament\Schemas\Schema;
use Illuminate\Database\Eloquent\Builder;

class BienForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->columns(1)
            ->components([
                Section::make('Datos principales')
                    ->columns(2)
                    ->schema([
                        TextInput::make('nombre')
                            ->placeholder('Ej.: Silla negra')
                            ->required()
                            ->maxLength(150),
                        Select::make('categoriaId')
                            ->label('Categoría')
                            ->relationship('categoria', 'nombre')
                            ->searchable()
                            ->preload()
                            ->required()
                            ->disabledOn('edit')
                            ->helperText('Define el código. No se puede cambiar después.'),
                        Textarea::make('descripcion')
                            ->label('Descripción')
                            ->placeholder('Color, tamaño, material')
                            ->columnSpanFull(),
                        FileUpload::make('foto')
                            ->image()
                            ->disk('local')
                            ->directory('bienes')
                            ->visibility('private')
                            ->maxSize(10240)
                            ->automaticallyResizeImagesMode('contain')
                            ->automaticallyResizeImagesToWidth('1200')
                            ->automaticallyResizeImagesToHeight('1200')
                            ->automaticallyUpscaleImagesWhenResizing(false)
                            ->columnSpanFull(),
                    ]),

                Section::make('Registro')
                    ->columns(2)
                    ->schema([
                        Radio::make('tipoRegistro')
                            ->label('Forma de registro')
                            ->options(TipoRegistro::class)
                            ->descriptions([
                                TipoRegistro::Unidad->value => 'Sillas, mesas y equipos. Cada uno tendrá su código y su QR.',
                                TipoRegistro::Cantidad->value => 'Vajilla y cosas pequeñas. Un solo código para todo el grupo.',
                            ])
                            ->default(TipoRegistro::Unidad)
                            ->required()
                            ->live()
                            ->disabledOn('edit')
                            ->columnSpanFull(),
                        TextInput::make('cantidad')
                            ->numeric()
                            ->integer()
                            ->minValue(1)
                            ->maxValue(fn (Get $get): int => self::esPorUnidad($get) ? 500 : 100000)
                            ->default(1)
                            ->required()
                            ->live(onBlur: true)
                            ->helperText(fn (Get $get): string => self::esPorUnidad($get)
                                ? 'Si hay 50 sillas iguales, escribe 50 y se crearán 50 bienes.'
                                : 'Cuántas piezas hay en el grupo.')
                            ->hidden(fn (Get $get, string $operation): bool => $operation === 'edit' && self::esPorUnidad($get)),
                        Select::make('loteId')
                            ->label('Lote')
                            ->relationship('lote', 'nombre')
                            ->searchable()
                            ->preload()
                            ->helperText('Para agrupar bienes iguales, como "Sillas negras".')
                            ->createOptionForm([
                                TextInput::make('nombre')
                                    ->placeholder('Ej.: Sillas negras')
                                    ->required()
                                    ->maxLength(150),
                            ]),
                    ]),

                Section::make('Ubicación')
                    ->columns(2)
                    ->schema([
                        Select::make('ambienteId')
                            ->label('Ambiente')
                            ->relationship('ambiente', 'nombre', fn (Builder $query, ?Bien $record) => $query
                                ->where(fn (Builder $q) => $q->where('activo', true)->orWhere('id', $record?->ambienteId)))
                            ->searchable()
                            ->preload()
                            ->required()
                            ->helperText('Dónde está.'),
                        Select::make('ministerioId')
                            ->label('Ministerio')
                            ->relationship('ministerio', 'nombre', fn (Builder $query, ?Bien $record) => $query
                                ->where(fn (Builder $q) => $q->where('activo', true)->orWhere('id', $record?->ministerioId)))
                            ->searchable()
                            ->preload()
                            ->required()
                            ->helperText('Quién responde por el bien.'),
                    ]),

                Section::make('Detalles')
                    ->columns(2)
                    ->schema([
                        Select::make('estado')
                            ->options(EstadoConservacion::class)
                            ->default(EstadoConservacion::Bueno)
                            ->selectablePlaceholder(false)
                            ->required(),
                        TextInput::make('marca')
                            ->maxLength(80),
                        TextInput::make('modelo')
                            ->maxLength(80),
                        TextInput::make('numeroSerie')
                            ->label('Número de serie')
                            ->maxLength(100)
                            ->visible(fn (Get $get): bool => self::esPorUnidad($get) && (int) $get('cantidad') <= 1),
                    ]),

                Section::make('Procedencia')
                    ->columns(2)
                    ->schema([
                        Select::make('propiedad')
                            ->label('¿De quién es?')
                            ->options(PropiedadBien::class)
                            ->default(PropiedadBien::Propio)
                            ->selectablePlaceholder(false)
                            ->required()
                            ->live(),
                        TextInput::make('propietario')
                            ->required()
                            ->maxLength(150)
                            ->hidden(fn (Get $get): bool => self::valor($get('propiedad')) === PropiedadBien::Propio->value),
                        Select::make('origen')
                            ->options(OrigenBien::class)
                            ->default(OrigenBien::Desconocido)
                            ->selectablePlaceholder(false)
                            ->required(),
                        DatePicker::make('fechaAdquisicion')
                            ->label('Fecha de adquisición')
                            ->maxDate(now()),
                        Textarea::make('observaciones')
                            ->columnSpanFull(),
                    ]),
            ]);
    }

    private static function esPorUnidad(Get $get): bool
    {
        return self::valor($get('tipoRegistro')) !== TipoRegistro::Cantidad->value;
    }

    // El formulario puede devolver el enum o su texto
    private static function valor(mixed $estado): ?string
    {
        return $estado instanceof \BackedEnum ? $estado->value : $estado;
    }
}