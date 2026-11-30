<?php

namespace App\Models;

use App\Enums\TipoMovimientoEmpleado;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

/** Historial de la carrera del empleado (ingreso, cambios, baja, reincorporación). */
class EmpleadoMovimiento extends Model
{
    protected $table = 'empleado_movimientos';

    protected $fillable = ['empleado_id', 'tipo', 'unidad_id', 'cargo_id', 'fecha', 'documento_id', 'observacion', 'creado_por'];

    protected function casts(): array
    {
        return [
            'tipo' => TipoMovimientoEmpleado::class,
            'fecha' => 'date',
        ];
    }

    public function empleado(): BelongsTo
    {
        return $this->belongsTo(Empleado::class);
    }

    public function unidad(): BelongsTo
    {
        return $this->belongsTo(Unidad::class);
    }

    public function cargo(): BelongsTo
    {
        return $this->belongsTo(Cargo::class);
    }

    /** Memorándum de respaldo. */
    public function documento(): BelongsTo
    {
        return $this->belongsTo(DocumentoEmpleado::class, 'documento_id');
    }

    public function creador(): BelongsTo
    {
        return $this->belongsTo(User::class, 'creado_por');
    }
}
