<?php

namespace App\Rules;

use Closure;
use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;

/**
 * No permite repetir un nombre aunque cambien las mayúsculas,
 * los acentos o los espacios: "Salón" y "salon" son el mismo.
 */
class NombreUnico implements ValidationRule
{
    /** @param class-string<Model> $modelo */
    public function __construct(
        private string $modelo,
        private ?int $ignorarId = null,
    ) {}

    public function validate(string $attribute, mixed $value, Closure $fail): void
    {
        $existe = $this->modelo::query()
            ->when($this->ignorarId, fn ($query) => $query->whereKeyNot($this->ignorarId))
            ->pluck('nombre')
            ->contains(fn (string $nombre): bool => $this->igualar($nombre) === $this->igualar((string) $value));

        if ($existe) {
            $fail('Ya existe un registro con ese nombre.');
        }
    }

    private function igualar(string $texto): string
    {
        return Str::of($texto)->squish()->ascii()->lower()->toString();
    }
}
