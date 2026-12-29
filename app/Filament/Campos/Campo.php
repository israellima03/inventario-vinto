<?php

namespace App\Filament\Campos;

use App\Http\Controllers\FotoController;
use App\Rules\NombreUnico;
use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Components\View;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;

/**
 * Campos que se repiten en varios formularios, con sus validaciones.
 */
class Campo
{
    public static function nombre(string $ejemplo, int $maximo = 100): TextInput
    {
        return TextInput::make('nombre')
            ->placeholder("Ej.: {$ejemplo}")
            ->required()
            ->minLength(2)
            ->maxLength($maximo)
            ->regex('/\pL/u')
            ->validationMessages(['regex' => 'El nombre debe tener al menos una letra.'])
            ->trim()
            ->dehydrateStateUsing(fn (?string $state): string => Str::squish($state ?? ''));
    }

    /** @param class-string<Model> $modelo */
    public static function nombreUnico(string $modelo, string $ejemplo, int $maximo = 100): TextInput
    {
        return self::nombre($ejemplo, $maximo)
            ->rule(fn (?Model $record): NombreUnico => new NombreUnico(
                $modelo,
                $record instanceof $modelo ? $record->getKey() : null,
            ));
    }

    public static function texto(string $campo, string $etiqueta, int $maximo = 500): Textarea
    {
        return Textarea::make($campo)
            ->label($etiqueta)
            ->maxLength($maximo)
            ->trim()
            ->columnSpanFull();
    }

    public static function foto(string $carpeta): FileUpload
    {
        return FileUpload::make('foto')
            ->image()
            ->acceptedFileTypes(['image/jpeg', 'image/png', 'image/webp'])
            ->validationMessages(['mimetypes' => 'La foto debe ser JPG, PNG o WEBP.'])
            ->disk('fotos')
            ->directory($carpeta)
            ->visibility('private')
            // Muestra la foto guardada al editar
            ->fetchFileInformation(false)
            ->getUploadedFileUsing(fn (string $file): array => [
                'name' => basename($file),
                'size' => 0,
                'type' => null,
                'url' => FotoController::url($file),
            ])
            ->maxSize(10240)
            ->automaticallyResizeImagesMode('contain')
            ->automaticallyResizeImagesToWidth('1200')
            ->automaticallyResizeImagesToHeight('1200')
            ->automaticallyUpscaleImagesWhenResizing(false)
            ->belowContent(View::make('filament.campos.camara')) // Botón "Tomar foto"
            ->columnSpanFull();
    }
}
