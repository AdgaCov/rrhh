<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

/**
 * Cuenta técnica de administración (sin empleado asociado).
 * La contraseña se toma de ADMIN_PASSWORD o se genera y se muestra una sola vez.
 * Se exige cambiarla en el primer ingreso.
 */
class AdminSeeder extends Seeder
{
    public function run(): void
    {
        if (User::withTrashed()->where('username', 'admin')->exists()) {
            $this->command?->info('La cuenta "admin" ya existe; no se modifica.');

            return;
        }

        $password = env('ADMIN_PASSWORD') ?: Str::password(14, symbols: false);

        $admin = User::create([
            'empleado_id' => null,
            'username' => 'admin',
            'email' => env('ADMIN_EMAIL'),
            'password' => $password,
            'debe_cambiar_password' => true,
            'activo' => true,
        ]);

        $admin->assignRole('admin');

        if (! env('ADMIN_PASSWORD')) {
            $this->command?->warn("Cuenta técnica creada → usuario: admin  contraseña temporal: {$password}");
        }
    }
}
