<?php

namespace App\Http\Controllers;

use Illuminate\Support\Facades\Storage;
use Symfony\Component\HttpFoundation\StreamedResponse;

/**
 * Entrega las fotos solo a quien inició sesión, sin importar si están
 * en la computadora o en el almacén de internet.
 */
class FotoController extends Controller
{
    public function __invoke(string $ruta): StreamedResponse
    {
        abort_unless(Storage::disk('fotos')->exists($ruta), 404);

        // Cada foto nueva tiene otro nombre: el navegador puede guardarla
        return Storage::disk('fotos')->response($ruta, headers: [
            'Cache-Control' => 'private, max-age=604800',
        ]);
    }

    // La dirección para mostrar una foto
    public static function url(?string $ruta): ?string
    {
        return $ruta ? route('filament.admin.fotos.ver', ['ruta' => $ruta]) : null;
    }
}
