<?php

namespace Database\Seeders;

use App\Enums\Permiso;
use App\Enums\Rol;
use App\Models\User;
use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\Models\Role;
use Spatie\Permission\PermissionRegistrar;

/**
 * Se puede ejecutar las veces que haga falta: no duplica nada.
 */
class RolSeeder extends Seeder
{
    public function run(): void
    {
        app(PermissionRegistrar::class)->forgetCachedPermissions();

        foreach (Permiso::cases() as $permiso) {
            Permission::firstOrCreate(['name' => $permiso->value, 'guard_name' => 'web']);
        }

        foreach (Rol::cases() as $rol) {
            Role::firstOrCreate(['name' => $rol->value, 'guard_name' => 'web'])
                ->syncPermissions(array_column($rol->permisos(), 'value'));
        }

        // Si nadie es administrador, lo será el primer usuario creado
        if (! User::role(Rol::Administrador->value)->exists()) {
            User::orderBy('id')->first()?->assignRole(Rol::Administrador->value);
        }
    }
}