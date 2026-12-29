<?php

namespace App\Models;

class Ministerio extends ModeloBase
{
    protected $table = 'ministerios';

    protected $fillable = ['nombre', 'descripcion', 'encargadoNombre', 'encargadoTelefono', 'activo'];

    protected function casts(): array
    {
        return ['activo' => 'boolean'];
    }
}