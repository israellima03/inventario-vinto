<?php

namespace App\Policies;

use App\Enums\Permiso;
use App\Models\User;
use Illuminate\Database\Eloquent\Model;

/**
 * La misma regla para ambientes, ministerios y categorías.
 */
class OrganizacionPolicy
{
    public function viewAny(User $user): bool
    {
        return $user->can(Permiso::OrganizacionGestionar->value);
    }

    public function create(User $user): bool
    {
        return $user->can(Permiso::OrganizacionGestionar->value);
    }

    public function update(User $user, Model $registro): bool
    {
        return $user->can(Permiso::OrganizacionGestionar->value);
    }

    public function delete(User $user, Model $registro): bool
    {
        return $user->can(Permiso::OrganizacionGestionar->value);
    }
}