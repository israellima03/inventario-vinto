<?php

namespace App\Http\Controllers;

use App\Models\Bien;
use App\Services\QrService;
use Illuminate\Http\Request;
use Illuminate\View\View;

class EtiquetaController extends Controller
{
    /**
     * Hoja de etiquetas para imprimir.
     * Recibe ?ids=1,2,3 o ?loteId=5
     */
    public function __invoke(Request $request, QrService $qr): View
    {
        $ids = array_filter(array_map('intval', explode(',', $request->string('ids'))));
        $loteId = $request->integer('loteId');

        $bienes = Bien::activos()
            ->when(
                $loteId,
                fn ($query) => $query->where('loteId', $loteId),
                fn ($query) => $query->whereKey($ids),
            )
            ->orderBy('codigo')
            ->get();

        return view('etiquetas.imprimir', [
            'hojas' => $bienes->chunk(24), // 3 columnas x 8 filas
            'total' => $bienes->count(),
            'qr' => $qr,
        ]);
    }
}