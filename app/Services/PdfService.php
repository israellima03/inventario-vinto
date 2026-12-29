<?php

namespace App\Services;

use Dompdf\Dompdf;

class PdfService
{
    /**
     * Convierte una vista Blade en un PDF tamaño carta.
     */
    public function crear(string $vista, array $datos, bool $horizontal = false): string
    {
        // Un PDF con cientos de etiquetas necesita más tiempo y memoria
        set_time_limit(120);
        ini_set('memory_limit', '512M');

        $pdf = new Dompdf(['defaultFont' => 'Helvetica']);
        $pdf->loadHtml(view($vista, $datos)->render(), 'UTF-8');
        $pdf->setPaper('letter', $horizontal ? 'landscape' : 'portrait');
        $pdf->render();

        return $pdf->output();
    }
}
