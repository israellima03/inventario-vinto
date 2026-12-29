<?php

namespace App\Policies;

use App\Enums\Permiso;
use App\Models\Bien;
use App\Models\Lote;
use App\Models\User;

class LotePolicy
{
    public function viewAny(User $user): bool
    {
        return true;
    }

    // Quien registra bienes también puede crear su lote
    public function create(User $user): bool
    {
        return $user->can('create', Bien::class);
    }

    // Un lote puede tener bienes de varios ministerios: solo lo cambia quien los maneja todos
    public function update(User $user, Lote $lote): bool
    {
        return $user->can(Permiso::BienesTodos->value);
    }

    public function delete(User $user, Lote $lote): bool
    {
        return $user->can(Permiso::BienesTodos->value);
    }
}