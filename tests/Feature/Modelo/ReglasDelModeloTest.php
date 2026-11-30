<?php

namespace Tests\Feature\Modelo;

use App\Enums\AlcanceExcepcion;
use App\Enums\EstadoCredencial;
use App\Enums\OrigenMarcacion;
use App\Enums\TipoExcepcion;
use App\Enums\TipoMovimientoVacacion;
use App\Models\Credencial;
use App\Models\CorreccionMarcacion;
use App\Models\Empleado;
use App\Models\ExcepcionHorario;
use App\Models\Marcacion;
use App\Models\Unidad;
use App\Models\User;
use App\Models\VacacionMovimiento;
use Database\Seeders\RolesPermisosSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use LogicException;
use Tests\TestCase;

/**
 * Reglas de negocio descritas en modelo-bd-sistema-rrhh.md.
 */
class ReglasDelModeloTest extends TestCase
{
    use RefreshDatabase;

    private User $rrhh;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed(RolesPermisosSeeder::class);
        $this->rrhh = User::factory()->create();
        $this->rrhh->assignRole('rrhh');
    }

    public function test_roles_y_permisos(): void
    {
        $admin = User::factory()->create()->assignRole('admin');
        $usuario = User::factory()->create()->assignRole('usuario');

        $this->assertTrue($admin->can('auditoria.ver'));
        $this->assertTrue($admin->can('boletas.aprobar_rrhh'));
        $this->assertTrue($this->rrhh->can('asistencia.corregir'));
        $this->assertFalse($this->rrhh->can('biometricos.gestionar'));
        $this->assertTrue($usuario->can('boletas.solicitar'));
        $this->assertFalse($usuario->can('vacaciones.ver_saldos'));
    }

    public function test_el_jefe_es_quien_figura_en_la_unidad(): void
    {
        $jefe = User::factory()->conEmpleado()->create()->assignRole('usuario');
        $this->assertFalse($jefe->esJefe());

        Unidad::find($jefe->empleado->unidad_id)->update(['jefe_empleado_id' => $jefe->empleado_id]);

        $this->assertTrue($jefe->esJefe());
    }

    public function test_solo_hay_una_credencial_vigente(): void
    {
        $empleado = Empleado::factory()->create();

        $primera = Credencial::emitir($empleado, $this->rrhh, ['fecha_vencimiento' => now()->addYear()]);
        $segunda = Credencial::emitir($empleado, $this->rrhh, ['fecha_vencimiento' => now()->addYear()]);

        $this->assertSame(EstadoCredencial::Reemplazada, $primera->fresh()->estado);
        $this->assertSame(EstadoCredencial::Vigente, $segunda->estado);
        $this->assertSame(1, $empleado->credenciales()->where('estado', EstadoCredencial::Vigente)->count());
        $this->assertMatchesRegularExpression('/^CRED-\d{4}-0002$/', $segunda->numero);
    }

    public function test_las_marcaciones_no_se_editan_ni_se_borran(): void
    {
        $empleado = Empleado::factory()->create();
        $m = Marcacion::create([
            'codigo_biometrico' => $empleado->codigo_biometrico,
            'empleado_id' => $empleado->id,
            'fecha_hora' => now(),
            'origen' => OrigenMarcacion::Dispositivo,
        ]);

        try {
            $m->update(['fecha_hora' => now()->subHour()]);
            $this->fail('Se permitió editar una marcación');
        } catch (LogicException) {
        }

        $this->expectException(LogicException::class);
        $m->delete();
    }

    public function test_correccion_agregar_crea_marcacion_manual(): void
    {
        $empleado = Empleado::factory()->create();

        $c = CorreccionMarcacion::agregar($empleado, now()->setTime(8, 0), 'Olvidó marcar', $this->rrhh);

        $m = $c->marcacionCreada;
        $this->assertNotNull($m);
        $this->assertSame(OrigenMarcacion::Manual, $m->origen);
        $this->assertNull($m->biometrico_id);
    }

    public function test_correccion_anular_conserva_la_marca_original(): void
    {
        $empleado = Empleado::factory()->create();
        $m = Marcacion::create([
            'codigo_biometrico' => $empleado->codigo_biometrico,
            'empleado_id' => $empleado->id,
            'fecha_hora' => now(),
        ]);

        $c = CorreccionMarcacion::anular($m, 'Marcación duplicada', $this->rrhh);

        $m->refresh();
        $this->assertTrue($m->anulada);
        $this->assertSame($c->id, $m->correccion_id);
        $this->assertSame(0, Marcacion::validas()->count());
        $this->assertSame(1, Marcacion::count());
    }

    public function test_el_saldo_de_vacaciones_es_la_suma_del_libro(): void
    {
        $empleado = Empleado::factory()->create();
        $base = ['empleado_id' => $empleado->id, 'gestion' => 2026, 'creado_por' => $this->rrhh->id];

        VacacionMovimiento::create([...$base, 'tipo' => TipoMovimientoVacacion::Asignacion, 'dias' => 15]);
        VacacionMovimiento::create([...$base, 'tipo' => TipoMovimientoVacacion::Consumo, 'dias' => -3]);
        VacacionMovimiento::create([...$base, 'tipo' => TipoMovimientoVacacion::Reversion, 'dias' => 3]);
        VacacionMovimiento::create([...$base, 'tipo' => TipoMovimientoVacacion::Consumo, 'dias' => -2.5]);

        $this->assertSame(12.5, $empleado->saldoVacaciones(2026));

        $this->expectException(LogicException::class);
        VacacionMovimiento::first()->delete();
    }

    public function test_prioridad_de_excepciones_de_horario(): void
    {
        $empleado = Empleado::factory()->create();
        $fecha = now()->startOfDay();
        $base = ['fecha' => $fecha, 'tipo' => TipoExcepcion::SalidaAnticipada, 'creado_por' => $this->rrhh->id];

        ExcepcionHorario::create([...$base, 'alcance' => AlcanceExcepcion::General, 'hora_salida' => '15:00', 'motivo' => 'General']);
        $this->assertSame('General', ExcepcionHorario::aplicable($empleado, $fecha)->motivo);

        ExcepcionHorario::create([...$base, 'alcance' => AlcanceExcepcion::Sede, 'sede_id' => $empleado->sede_id, 'hora_salida' => '14:00', 'motivo' => 'Sede']);
        $this->assertSame('Sede', ExcepcionHorario::aplicable($empleado, $fecha)->motivo);

        ExcepcionHorario::create([...$base, 'alcance' => AlcanceExcepcion::Unidad, 'unidad_id' => $empleado->unidad_id, 'hora_salida' => '13:00', 'motivo' => 'Unidad']);
        $this->assertSame('Unidad', ExcepcionHorario::aplicable($empleado, $fecha)->motivo);

        ExcepcionHorario::create([...$base, 'alcance' => AlcanceExcepcion::Empleado, 'empleado_id' => $empleado->id, 'hora_salida' => '12:00', 'motivo' => 'Empleado']);
        $this->assertSame('Empleado', ExcepcionHorario::aplicable($empleado, $fecha)->motivo);

        // Una excepción de otra unidad no aplica.
        $otro = Empleado::factory()->create();
        $this->assertSame('General', ExcepcionHorario::aplicable($otro, $fecha)->motivo);
    }

    public function test_los_cambios_quedan_en_auditoria(): void
    {
        $empleado = Empleado::factory()->create();
        $this->actingAs($this->rrhh);

        $empleado->update(['telefono' => '70000000']);

        $log = \Spatie\Activitylog\Models\Activity::where('subject_type', Empleado::class)
            ->where('subject_id', $empleado->id)->where('event', 'updated')->latest('id')->first();

        $this->assertNotNull($log);
        $this->assertSame($this->rrhh->id, $log->causer_id);
        $this->assertSame('70000000', $log->properties['attributes']['telefono']);
    }
}
