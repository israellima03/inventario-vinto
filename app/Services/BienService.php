<?php

namespace App\Services;

use App\Enums\TipoRegistro;
use App\Models\Bien;
use App\Models\Categoria;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;

class BienService
{
    /**
     * Registra uno o varios bienes y les asigna su código.
     *
     * Uno por uno: crea tantos bienes como diga la cantidad.
     * Por cantidad: crea un solo bien que guarda la cantidad.
     *
     * @return Collection<int, Bien>
     */
    public function registrar(array $datos, int $usuarioId): Collection
    {
        $tipo = $datos['tipoRegistro'];
        $tipo = $tipo instanceof TipoRegistro ? $tipo : TipoRegistro::from($tipo);

        $copias = $tipo === TipoRegistro::Unidad ? max(1, (int) $datos['cantidad']) : 1;

        // La serie identifica a un solo bien
        if ($copias > 1) {
            $datos['numeroSerie'] = null;
        }

        return DB::transaction(function () use ($datos, $copias, $usuarioId): Collection {
            // Bloquea la categoría para que dos personas no obtengan el mismo número
            $categoria = Categoria::query()->lockForUpdate()->findOrFail($datos['categoriaId']);

            $bienes = collect();

            for ($i = 0; $i < $copias; $i++) {
                $categoria->ultimoNumero++;

                $bien = new Bien($datos);
                $bien->codigo = sprintf('%s-%04d', $categoria->prefijo, $categoria->ultimoNumero);
                $bien->registradoPor = $usuarioId;
                $bien->save();

                $bienes->push($bien);
            }

            $categoria->save();

            return $bienes;
        });
    }
}