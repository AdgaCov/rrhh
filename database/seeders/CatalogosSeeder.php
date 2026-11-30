<?php

namespace Database\Seeders;

use App\Enums\CategoriaDocumento;
use App\Models\Configuracion;
use App\Models\Horario;
use App\Models\TipoBoleta;
use App\Models\TipoDocumento;
use Illuminate\Database\Seeder;

/**
 * Catálogos iniciales editables desde el sistema: tipos de documento,
 * tipos de boleta, un horario base y parámetros de configuración.
 * Es idempotente: se puede volver a ejecutar sin duplicar.
 */
class CatalogosSeeder extends Seeder
{
    public function run(): void
    {
        $this->tiposDocumento();
        $this->tiposBoleta();
        $this->horarioBase();
        $this->configuraciones();
    }

    private function tiposDocumento(): void
    {
        $tipos = [
            ['Cédula de identidad', CategoriaDocumento::Personal, true, true],
            ['Certificado de nacimiento', CategoriaDocumento::Personal, false, false],
            ['Hoja de vida', CategoriaDocumento::Personal, true, false],
            ['Título académico', CategoriaDocumento::Academico, false, false],
            ['Título en provisión nacional', CategoriaDocumento::Academico, false, false],
            ['Certificado de antecedentes', CategoriaDocumento::Personal, true, true],
            ['Contrato', CategoriaDocumento::Contractual, true, true],
            ['Memorándum de designación', CategoriaDocumento::Laboral, false, false],
            ['Memorándum de cambio', CategoriaDocumento::Laboral, false, false],
            ['Declaración jurada de bienes y rentas', CategoriaDocumento::Laboral, true, false],
            ['Certificado de trabajo', CategoriaDocumento::Laboral, false, false],
        ];

        foreach ($tipos as [$nombre, $categoria, $obligatorio, $vence]) {
            TipoDocumento::firstOrCreate(['nombre' => $nombre], [
                'categoria' => $categoria,
                'obligatorio' => $obligatorio,
                'requiere_vencimiento' => $vence,
                'activo' => true,
            ]);
        }
    }

    private function tiposBoleta(): void
    {
        // codigo, nombre, con_goce, descuenta_vacacion, requiere_adjunto, requiere_jefe, max_horas_mes
        $tipos = [
            ['PER', 'Permiso personal', true, false, false, true, 8],
            ['SAL', 'Permiso por salud', true, false, true, true, null],
            ['COM', 'Comisión de servicio', true, false, false, true, null],
            ['VAC', 'Vacación', true, true, false, true, null],
            ['LIC', 'Licencia', true, false, true, false, null],
            ['SGH', 'Permiso sin goce de haber', false, false, false, true, null],
        ];

        foreach ($tipos as [$codigo, $nombre, $goce, $descuenta, $adjunto, $jefe, $max]) {
            TipoBoleta::firstOrCreate(['codigo' => $codigo], [
                'nombre' => $nombre,
                'con_goce' => $goce,
                'descuenta_vacacion' => $descuenta,
                'requiere_adjunto' => $adjunto,
                'requiere_aprobacion_jefe' => $jefe,
                'max_horas_mes' => $max,
                'activo' => true,
            ]);
        }
    }

    private function horarioBase(): void
    {
        $horario = Horario::firstOrCreate(['nombre' => 'Continuo 08:00–16:00'], [
            'tolerancia_entrada_min' => 10,
            'tolerancia_salida_min' => 0,
            'activo' => true,
        ]);

        foreach (range(1, 7) as $dia) {
            $laborable = $dia <= 5;
            $horario->detalles()->firstOrCreate(['dia_semana' => $dia], [
                'es_laborable' => $laborable,
                'hora_entrada' => $laborable ? '08:00' : null,
                'hora_salida' => $laborable ? '16:00' : null,
            ]);
        }
    }

    private function configuraciones(): void
    {
        $valores = [
            ['tolerancia_entrada_min', '10', 'Tolerancia de entrada por defecto, en minutos'],
            ['tolerancia_salida_min', '0', 'Tolerancia de salida por defecto, en minutos'],
            ['correo_rrhh', '', 'Correo de RRHH para avisos del sistema'],
            ['dia_cierre_mes', '25', 'Día del mes en que se cierra la asistencia'],
            ['dias_aviso_vencimiento', '30', 'Días de anticipación para avisar el vencimiento de documentos'],
            ['vigencia_credencial_meses', '12', 'Meses de vigencia de una credencial nueva'],
        ];

        foreach ($valores as [$clave, $valor, $descripcion]) {
            Configuracion::firstOrCreate(['clave' => $clave], ['valor' => $valor, 'descripcion' => $descripcion]);
        }
    }
}
