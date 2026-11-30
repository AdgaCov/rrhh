<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

/** Horario de un día de la semana. El segundo tramo solo se usa en jornada discontinua. */
class HorarioDetalle extends Model
{
    protected $table = 'horario_detalles';

    protected $fillable = [
        'horario_id', 'dia_semana', 'es_laborable',
        'hora_entrada', 'hora_salida', 'hora_entrada_2', 'hora_salida_2',
    ];

    protected function casts(): array
    {
        return [
            'dia_semana' => 'integer',
            'es_laborable' => 'boolean',
        ];
    }

    public function horario(): BelongsTo
    {
        return $this->belongsTo(Horario::class);
    }

    public function esDiscontinuo(): bool
    {
        return $this->hora_entrada_2 !== null && $this->hora_salida_2 !== null;
    }
}
