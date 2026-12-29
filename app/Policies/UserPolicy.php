<?php

namespace App\Policies;

use App\Enums\Permiso;
use App\Models\User;

class UserPolicy
{
    public function viewAny(User $user): bool
    {
        return $user->can(Permiso::UsuariosGestionar->value);
    }

    public function create(User $user): bool
    {
        return $user->can(Permiso::UsuariosGestionar->value);
    }

    public function update(User $user, User $usuario): bool
    {
        return $user->can(Permiso::UsuariosGestionar->value);
    }

    // No se borran, se desactivan: así se sabe quién registró cada bien
    public function delete(User $user, User $usuario): bool
    {
        return false;
    }
}