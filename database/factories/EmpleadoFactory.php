<?php

namespace Database\Factories;

use App\Enums\EstadoEmpleado;
use App\Enums\TipoContrato;
use App\Models\Cargo;
use App\Models\Empleado;
use App\Models\Unidad;
use Illuminate\Database\Eloquent\Factories\Factory;

/** @extends Factory<Empleado> */
class EmpleadoFactory extends Factory
{
    public function definition(): array
    {
        return [
            'codigo_biometrico' => (string) fake()->unique()->numberBetween(1000, 99999),
            'ci' => (string) fake()->unique()->numberBetween(1000000, 14999999),
            'ci_expedido' => fake()->randomElement(['LP', 'CB', 'SC', 'OR', 'PT', 'CH', 'TJ', 'BN', 'PD']),
            'nombres' => fake()->firstName(),
            'apellido_paterno' => fake()->lastName(),
            'apellido_materno' => fake()->lastName(),
            'fecha_nacimiento' => fake()->dateTimeBetween('-60 years', '-20 years')->format('Y-m-d'),
            'telefono' => fake()->numerify('7#######'),
            'email' => fake()->unique()->safeEmail(),
            'unidad_id' => Unidad::factory(),
            'sede_id' => fn (array $a) => Unidad::find($a['unidad_id'])->sede_id,
            'cargo_id' => Cargo::factory(),
            'tipo_contrato' => TipoContrato::Planta,
            'fecha_ingreso' => fake()->dateTimeBetween('-10 years', '-1 month')->format('Y-m-d'),
            'estado' => EstadoEmpleado::Activo,
        ];
    }
}
