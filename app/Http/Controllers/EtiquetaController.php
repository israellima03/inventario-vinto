<?php

namespace App\Http\Controllers;

use App\Models\Bien;
use App\Services\PdfService;
use App\Services\QrService;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Support\Collection;
use Illuminate\View\View;

/**
 * Etiquetas QR. Las dos páginas reciben ?ids=1,2,3 o ?loteId=5
 */
class EtiquetaController extends Controller
{
    private const POR_HOJA = 24; // 3 columnas x 8 filas

    public function __construct(private QrService $qr) {}

    // Hoja en pantalla, para imprimir
    public function imprimir(Request $request): View
    {
        $bienes = $this->bienes($request);

        return view('etiquetas.imprimir', [
            'hojas' => $bienes->chunk(self::POR_HOJA),
            'total' => $bienes->count(),
            'qr' => $this->qr,
            'enlacePdf' => route('filament.admin.etiquetas.pdf', $request->only('ids', 'loteId')),
        ]);
    }

    // La misma hoja, como archivo PDF
    public function pdf(Request $request, PdfService $pdf): Response
    {
        $bienes = $this->bienes($request);
        abort_if($bienes->isEmpty(), 404);

        $nombre = $bienes->count() === 1 ? 'etiqueta-'.$bienes->first()->codigo : 'etiquetas';

        return response($pdf->crear('etiquetas.pdf', [
            'hojas' => $bienes->chunk(self::POR_HOJA),
            'qr' => $this->qr,
        ]), 200, [
            'Content-Type' => 'application/pdf',
            'Content-Disposition' => "attachment; filename=\"{$nombre}.pdf\"",
        ]);
    }

    /** @return Collection<int, Bien> */
    private function bienes(Request $request): Collection
    {
        $ids = array_filter(array_map('intval', explode(',', $request->string('ids'))));
        $loteId = $request->integer('loteId');

        return Bien::activos()
            ->when(
                $loteId,
                fn ($query) => $query->where('loteId', $loteId),
                fn ($query) => $query->whereKey($ids),
            )
            ->orderBy('codigo')
            ->get();
    }
}
