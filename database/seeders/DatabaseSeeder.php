<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    /**
     * Datos mínimos para arrancar el sistema en cualquier entorno.
     * Los datos de prueba están aparte: php artisan db:seed --class=DemoSeeder
     */
    public function run(): void
    {
        $this->call([
            RolesPermisosSeeder::class,
            CatalogosSeeder::class,
            AdminSeeder::class,
        ]);
    }
}
