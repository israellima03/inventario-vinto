<?php

namespace App\Models;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Ambiente extends ModeloBase
{
    protected $table = 'ambientes';

    protected $fillable = ['nombre', 'descripcion', 'activo'];

    protected function casts(): array
    {
        return ['activo' => 'boolean'];
    }
    public function bienes(): HasMany
    {
        return $this->hasMany(Bien::class, 'ambienteId');
    }
}