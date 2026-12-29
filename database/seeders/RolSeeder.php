<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Role;

class RolSeeder extends Seeder
{
    public function run(): void
    {
        foreach (['administrador', 'encargado', 'consulta'] as $rol) {
            Role::firstOrCreate(['name' => $rol, 'guard_name' => 'web']);
        }

        // El primer usuario creado será administrador
        User::orderBy('id')->first()?->assignRole('administrador');
    }
}