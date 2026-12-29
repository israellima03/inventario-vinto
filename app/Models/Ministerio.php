<?php

namespace App\Models;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Ministerio extends ModeloBase
{
    protected $table = 'ministerios';

    protected $fillable = ['nombre', 'descripcion', 'encargadoNombre', 'encargadoTelefono', 'activo'];

    protected function casts(): array
    {
        return ['activo' => 'boolean'];
    }
    public function bienes(): HasMany
    {
        return $this->hasMany(Bien::class, 'ministerioId');
    }
}