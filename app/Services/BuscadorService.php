<?php

namespace App\Services;

use App\Models\Bien;
use App\Models\Lote;

class BuscadorService
{
    /**
     * Busca un bien o un lote por su código.
     * Acepta "SON-0001", "son-1", "son 1" o "son1".
     */
    public function porCodigo(string $texto): Bien|Lote|null
    {
        $codigo = $this->normalizar($texto);

        return Bien::query()->firstWhere('codigo', $codigo)
            ?? Lote::query()->firstWhere('codigo', $codigo);
    }

    public function normalizar(string $texto): string
    {
        $texto = strtoupper(trim($texto));

        if (preg_match('/^([A-Z]+)[\s-]*(\d{1,9})$/', $texto, $partes)) {
            return sprintf('%s-%04d', $partes[1], (int) $partes[2]);
        }

        return $texto;
    }
}