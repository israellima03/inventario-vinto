<?php

namespace App\Services;

use App\Models\Bien;
use Illuminate\Database\Eloquent\Builder;
use OpenSpout\Common\Entity\Cell;
use OpenSpout\Common\Entity\Row;
use OpenSpout\Common\Entity\Style\Style;
use OpenSpout\Writer\XLSX\Options;
use OpenSpout\Writer\XLSX\Writer;

class ExportarBienesService
{
    public function __construct(private PdfService $pdf) {}

    /**
     * Lista resumida en PDF, para imprimir o compartir.
     */
    public function pdf(Builder $query): string
    {
        $bienes = $this->conRelaciones($query)->get();

        return $this->pdf->crear('bienes.pdf', [
            'bienes' => $bienes,
            'unidades' => $bienes->sum('cantidad'),
        ], horizontal: true);
    }

    /**
     * Lista completa en Excel. Devuelve la ruta del archivo temporal.
     */
    public function excel(Builder $query): string
    {
        $ruta = tempnam(sys_get_temp_dir(), 'bienes');

        $opciones = new Options;
        $opciones->setColumnWidth(14, 1);
        $opciones->setColumnWidth(32, 2);
        $opciones->setColumnWidth(20, ...range(3, count($this->columnas())));

        $excel = new Writer($opciones);
        $excel->openToFile($ruta);
        $excel->addRow(Row::fromValues(array_keys($this->columnas()), (new Style)->setFontBold()));

        // De 500 en 500, para no llenar la memoria
        foreach ($this->conRelaciones($query)->lazy(500) as $bien) {
            $excel->addRow(new Row(array_map(
                fn (callable $valor): Cell => $this->celda($valor($bien)),
                array_values($this->columnas()),
            )));
        }

        $excel->close();

        return $ruta;
    }

    /**
     * Título de cada columna del Excel y de dónde sale su dato.
     *
     * @return array<string, callable(Bien): mixed>
     */
    private function columnas(): array
    {
        return [
            'Código' => fn (Bien $bien) => $bien->codigo,
            'Nombre' => fn (Bien $bien) => $bien->nombre,
            'Descripción' => fn (Bien $bien) => $bien->descripcion,
            'Categoría' => fn (Bien $bien) => $bien->categoria->nombre,
            'Lote' => fn (Bien $bien) => $bien->lote?->nombre,
            'Ambiente' => fn (Bien $bien) => $bien->ambiente->nombre,
            'Ministerio' => fn (Bien $bien) => $bien->ministerio->nombre,
            'Cantidad' => fn (Bien $bien) => $bien->cantidad,
            'Estado' => fn (Bien $bien) => $bien->estado->getLabel(),
            'Situación' => fn (Bien $bien) => $bien->situacion->getLabel(),
            'Marca' => fn (Bien $bien) => $bien->marca,
            'Modelo' => fn (Bien $bien) => $bien->modelo,
            'Número de serie' => fn (Bien $bien) => $bien->numeroSerie,
            '¿De quién es?' => fn (Bien $bien) => $bien->propiedad->getLabel(),
            'Propietario' => fn (Bien $bien) => $bien->propietario,
            'Origen' => fn (Bien $bien) => $bien->origen->getLabel(),
            'Fecha de adquisición' => fn (Bien $bien) => $bien->fechaAdquisicion?->format('d/m/Y'),
            'Registrado por' => fn (Bien $bien) => $bien->registrador?->name,
            'Registrado el' => fn (Bien $bien) => $bien->createdAt->format('d/m/Y H:i'),
            'Observaciones' => fn (Bien $bien) => $bien->observaciones,
        ];
    }

    // El texto se guarda siempre como texto: si alguien escribió "=algo",
    // Excel no lo ejecuta como fórmula
    private function celda(mixed $valor): Cell
    {
        return is_int($valor)
            ? new Cell\NumericCell($valor, null)
            : new Cell\StringCell((string) $valor, null);
    }

    private function conRelaciones(Builder $query): Builder
    {
        return $query->with(['categoria', 'lote', 'ambiente', 'ministerio', 'registrador']);
    }
}
