<?php

namespace App\Models;

use App\Http\Controllers\FotoController;
use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Lote extends ModeloBase
{
    protected $table = 'lotes';

    protected $fillable = ['nombre', 'descripcion', 'foto'];

    protected static function booted(): void
    {
        // Al crear un lote se le asigna su código: LOT-0001, LOT-0002...
        static::creating(function (Lote $lote): void {
            $ultimo = static::query()->orderByDesc('id')->value('codigo');
            $numero = $ultimo ? ((int) substr($ultimo, 4)) + 1 : 1;

            $lote->codigo = sprintf('LOT-%04d', $numero);
            $lote->registradoPor ??= auth()->id();
        });
    }

    // Dirección para mostrar la foto en pantalla
    protected function fotoUrl(): Attribute
    {
        return Attribute::get(fn (): ?string => FotoController::url($this->foto));
    }

    public function bienes(): HasMany
    {
        return $this->hasMany(Bien::class, 'loteId');
    }
}