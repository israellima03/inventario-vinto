<?php

namespace App\Models;

class Ambiente extends ModeloBase
{
    protected $table = 'ambientes';

    protected $fillable = ['nombre', 'descripcion', 'activo'];

    protected function casts(): array
    {
        return ['activo' => 'boolean'];
    }
}