<?php

namespace App\Policies;

use App\Enums\Permiso;
use App\Models\Bien;
use App\Models\User;

class BienPolicy
{
    // Todos los que entran al sistema pueden ver el inventario
    public function viewAny(User $user): bool
    {
        return true;
    }

    public function view(User $user, Bien $bien): bool
    {
        return true;
    }

    public function create(User $user): bool
    {
        return $user->can(Permiso::BienesTodos->value)
            || ($user->can(Permiso::BienesGestionar->value) && $user->ministerios->isNotEmpty());
    }

    // El encargado solo edita los bienes de sus ministerios
    public function update(User $user, Bien $bien): bool
    {
        return $user->can(Permiso::BienesTodos->value)
            || ($user->can(Permiso::BienesGestionar->value) && $user->ministerios->contains('id', $bien->ministerioId));
    }

    // Eliminar es solo para corregir errores al registrar.
    // El encargado solo elimina lo que registró
    public function delete(User $user, Bien $bien): bool
    {
        return $user->can(Permiso::BienesTodos->value)
            || ($this->update($user, $bien) && $bien->registradoPor === $user->id);
    }

    // Para eliminar varios a la vez
    public function deleteAny(User $user): bool
    {
        return $user->can(Permiso::BienesGestionar->value);
    }
}