<?php

namespace Database\Factories;

use App\Models\Sede;
use App\Models\Unidad;
use Illuminate\Database\Eloquent\Factories\Factory;

/** @extends Factory<Unidad> */
class UnidadFactory extends Factory
{
    public function definition(): array
    {
        $nombre = 'Unidad de '.fake()->unique()->word();

        return [
            'nombre' => $nombre,
            'sigla' => strtoupper(substr(fake()->lexify('????'), 0, 4)),
            'unidad_padre_id' => null,
            'sede_id' => Sede::factory(),
            'jefe_empleado_id' => null,
            'activo' => true,
        ];
    }
}
