<?php

namespace App\Models;

use App\Models\Concerns\RegistraAuditoria;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

/** Asignación de horario con vigencia; al recalcular un mes pasado se usa la que regía. */
class EmpleadoHorario extends Model
{
    use RegistraAuditoria;

    protected $table = 'empleado_horarios';

    protected $fillable = ['empleado_id', 'horario_id', 'vigente_desde', 'vigente_hasta'];

    protected function casts(): array
    {
        return [
            'vigente_desde' => 'date',
            'vigente_hasta' => 'date',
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
}
