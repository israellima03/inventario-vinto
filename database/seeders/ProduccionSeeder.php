<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;

/**
 * Se ejecuta cada vez que arranca el servidor. No duplica nada.
 */
class ProduccionSeeder extends Seeder
{
    public function run(): void
    {
        ['nombre' => $nombre, 'correo' => $correo, 'clave' => $clave] = config('iglesia.administrador');

        // Solo la primera vez, cuando todavía no hay usuarios
        if ($correo && strlen((string) $clave) >= 8 && ! User::query()->exists()) {
            User::create([
                'name' => $nombre,
                'email' => strtolower($correo),
                'password' => $clave,
                'activo' => true,
            ]);
        }

        // Permisos, y el rol de administrador para el primer usuario
        $this->call(RolSeeder::class);
    }
}
