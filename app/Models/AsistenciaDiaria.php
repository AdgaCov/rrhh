<?php

namespace App\Models;

use App\Enums\EstadoAsistencia;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

/**
 * Una fila por empleado y día. Es el único cálculo del sistema: cruza las
 * marcaciones con el horario del día y las boletas aprobadas.
 */
class AsistenciaDiaria extends Model
{
    protected $table = 'asistencia_diaria';

    protected $fillable = [
        'empleado_id', 'fecha', 'horario_id', 'excepcion_id',
        'entrada_esperada', 'salida_esperada',
        'marcacion_entrada_id', 'marcacion_salida_id', 'entrada_real', 'salida_real',
        'minutos_atraso', 'minutos_salida_anticipada', 'minutos_extra',
        'estado', 'boleta_id', 'observacion', 'procesado_at',
    ];

    protected function casts(): array
    {
        return [
            'fecha' => 'date',
            'minutos_atraso' => 'integer',
            'minutos_salida_anticipada' => 'integer',
            'minutos_extra' => 'integer',
            'estado' => EstadoAsistencia::class,
            'procesado_at' => 'datetime',
        ];
    }

    public function empleado(): BelongsTo
    {
        return $this->belongsTo(Empleado::class);
    }

    public function horario(): BelongsTo
    {
        return $this->belongsTo(Horario::class);
    }

    public function excepcion(): BelongsTo
    {
        return $this->belongsTo(ExcepcionHorario::class, 'excepcion_id');
    }

    public function marcacionEntrada(): BelongsTo
    {
        return $this->belongsTo(Marcacion::class, 'marcacion_entrada_id');
    }

    public function marcacionSalida(): BelongsTo
    {
        return $this->belongsTo(Marcacion::class, 'marcacion_salida_id');
    }

    public function boleta(): BelongsTo
    {
        return $this->belongsTo(Boleta::class);
    }
}
