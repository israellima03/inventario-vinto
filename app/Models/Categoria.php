<?php

namespace App\Models;

class Categoria extends ModeloBase
{
    protected $table = 'categorias';

    protected $fillable = ['nombre', 'prefijo'];
}