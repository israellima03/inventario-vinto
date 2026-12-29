<?php

namespace App\Services;

use App\Enums\Rol;
use App\Models\User;
use Illuminate\Support\Arr;
use Illuminate\Support\Facades\DB;

class UsuarioService
{
    /**
     * Crea o actualiza un usuario con su rol y sus ministerios.
     */
    public function guardar(array $datos, User $usuario = new User): User
    {
        // Nadie se quita a sí mismo el acceso: siempre queda un administrador
        if ($usuario->exists && $usuario->is(auth()->user())) {
            $datos = Arr::only($datos, ['name', 'email', 'telefono']);
        }

        return DB::transaction(function () use ($datos, $usuario): User {
            $usuario->fill(Arr::only($datos, ['name', 'email', 'telefono', 'password', 'activo']))->save();

            if (isset($datos['rol'])) {
                $rol = $datos['rol'] instanceof Rol ? $datos['rol'] : Rol::from($datos['rol']);

                $usuario->syncRoles([$rol->value]);
                // Solo el encargado tiene ministerios a su cargo
                $usuario->ministerios()->sync($rol === Rol::Encargado ? $datos['ministerios'] ?? [] : []);
            }

            return $usuario;
        });
    }
}