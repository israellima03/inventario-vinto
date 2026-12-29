<?php

namespace App\Models;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Categoria extends ModeloBase
{
    protected $table = 'categorias';

    protected $fillable = ['nombre', 'prefijo'];
    public function bienes(): HasMany
    {
        return $this->hasMany(Bien::class, 'categoriaId');
    }
}