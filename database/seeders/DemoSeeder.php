<?php

namespace Database\Seeders;

use App\Enums\EstadoEmpleado;
use App\Enums\TipoContrato;
use App\Enums\TipoMovimientoEmpleado;
use App\Models\Cargo;
use App\Models\Empleado;
use App\Models\EmpleadoHorario;
use App\Models\EmpleadoMovimiento;
use App\Models\Horario;
use App\Models\Sede;
use App\Models\Unidad;
use App\Models\User;
use Illuminate\Database\Seeder;
use RuntimeException;

/**
 * Datos de EJEMPLO para probar el sistema en local. No usar en producción.
 *   php artisan db:seed --class=DemoSeeder
 * Usuarios (contraseña "password"): rrhh.demo, jefe.demo, usuario.demo
 */
class DemoSeeder extends Seeder
{
    public function run(): void
    {
        if (app()->environment('production')) {
            throw new RuntimeException('DemoSeeder no se ejecuta en producción.');
        }

        $sede = Sede::firstOrCreate(['nombre' => 'Oficina central (demo)'], [
            'direccion' => 'Av. Ejemplo 123', 'departamento' => 'La Paz', 'activo' => true,
        ]);

        $direccion = Unidad::firstOrCreate(['sigla' => 'DGA'], ['nombre' => 'Dirección General Administrativa', 'sede_id' => $sede->id]);
        $rrhh = Unidad::firstOrCreate(['sigla' => 'URH'], ['nombre' => 'Unidad de Recursos Humanos', 'sede_id' => $sede->id, 'unidad_padre_id' => $direccion->id]);
        $sistemas = Unidad::firstOrCreate(['sigla' => 'UTI'], ['nombre' => 'Unidad de Tecnologías de Información', 'sede_id' => $sede->id, 'unidad_padre_id' => $direccion->id]);

        $cargoRrhh = Cargo::firstOrCreate(['nombre' => 'Responsable de Recursos Humanos']);
        $cargoJefe = Cargo::firstOrCreate(['nombre' => 'Jefe de Unidad']);
        $cargoTecnico = Cargo::firstOrCreate(['nombre' => 'Técnico en Sistemas']);

        $horario = Horario::where('nombre', 'Continuo 08:00–16:00')->first();
        $admin = User::where('username', 'admin')->first();

        $personas = [
            ['rrhh.demo', 'rrhh', '1001', '9000001', 'María', 'Quispe', 'Mamani', $rrhh, $cargoRrhh],
            ['jefe.demo', 'usuario', '1002', '9000002', 'Carlos', 'Rojas', 'Flores', $sistemas, $cargoJefe],
            ['usuario.demo', 'usuario', '1003', '9000003', 'Ana', 'Choque', 'Condori', $sistemas, $cargoTecnico],
        ];

        foreach ($personas as [$username, $rol, $codigo, $ci, $nombres, $paterno, $materno, $unidad, $cargo]) {
            $empleado = Empleado::firstOrCreate(['ci' => $ci], [
                'codigo_biometrico' => $codigo,
                'ci_expedido' => 'LP',
                'nombres' => $nombres,
                'apellido_paterno' => $paterno,
                'apellido_materno' => $materno,
                'sede_id' => $sede->id,
                'unidad_id' => $unidad->id,
                'cargo_id' => $cargo->id,
                'tipo_contrato' => TipoContrato::Planta,
                'fecha_ingreso' => '2022-02-01',
                'estado' => EstadoEmpleado::Activo,
            ]);

            if ($empleado->wasRecentlyCreated && $admin) {
                EmpleadoMovimiento::create([
                    'empleado_id' => $empleado->id, 'tipo' => TipoMovimientoEmpleado::Ingreso,
                    'unidad_id' => $unidad->id, 'cargo_id' => $cargo->id,
                    'fecha' => '2022-02-01', 'creado_por' => $admin->id,
                ]);
            }

            if ($horario) {
                EmpleadoHorario::firstOrCreate(
                    ['empleado_id' => $empleado->id, 'horario_id' => $horario->id],
                    ['vigente_desde' => '2022-02-01'],
                );
            }

            $user = User::firstOrCreate(['username' => $username], [
                'empleado_id' => $empleado->id,
                'password' => 'password',
                'debe_cambiar_password' => false,
                'activo' => true,
            ]);
            $user->syncRoles([$rol]);

            if ($username === 'jefe.demo') {
                $sistemas->update(['jefe_empleado_id' => $empleado->id]);
            }
        }

        $this->command?->info('Datos demo listos. Usuarios: rrhh.demo, jefe.demo, usuario.demo (contraseña: password)');
    }
}
