<?php

namespace App\Models;

use App\Enums\EstadoConservacion;
use App\Enums\OrigenBien;
use App\Enums\PropiedadBien;
use App\Enums\SituacionBien;
use App\Enums\TipoRegistro;
use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Bien extends ModeloBase
{
    protected $table = 'bienes';

    protected $fillable = [
        'loteId', 'categoriaId', 'ambienteId', 'ministerioId',
        'nombre', 'descripcion', 'foto', 'marca', 'modelo', 'numeroSerie',
        'tipoRegistro', 'cantidad', 'estado', 'propiedad', 'propietario',
        'origen', 'fechaAdquisicion', 'observaciones',
    ];

    protected function casts(): array
    {
        return [
            'tipoRegistro' => TipoRegistro::class,
            'cantidad' => 'integer',
            'estado' => EstadoConservacion::class,
            'situacion' => SituacionBien::class,
            'propiedad' => PropiedadBien::class,
            'origen' => OrigenBien::class,
            'fechaAdquisicion' => 'date',
        ];
    }

    protected static function booted(): void
    {
        static::saving(function (Bien $bien): void {
            // Un bien "uno por uno" siempre vale 1
            if ($bien->tipoRegistro === TipoRegistro::Unidad) {
                $bien->cantidad = 1;
            }

            // Si es de la iglesia, no lleva propietario
            if ($bien->propiedad === PropiedadBien::Propio) {
                $bien->propietario = null;
            }
        });
    }

    // Foto propia o, si no tiene, la del lote
    protected function fotoVisible(): Attribute
    {
        return Attribute::get(fn (): ?string => $this->foto ?? $this->lote?->foto);
    }

    public function lote(): BelongsTo
    {
        return $this->belongsTo(Lote::class, 'loteId');
    }

    public function categoria(): BelongsTo
    {
        return $this->belongsTo(Categoria::class, 'categoriaId');
    }

    public function ambiente(): BelongsTo
    {
        return $this->belongsTo(Ambiente::class, 'ambienteId');
    }

    public function ministerio(): BelongsTo
    {
        return $this->belongsTo(Ministerio::class, 'ministerioId');
    }

    public function registrador(): BelongsTo
    {
        return $this->belongsTo(User::class, 'registradoPor');
    }
}