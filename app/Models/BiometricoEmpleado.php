<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

/** En qué equipos está registrado cada empleado. */
class BiometricoEmpleado extends Model
{
    protected $table = 'biometrico_empleados';

    protected $fillable = ['biometrico_id', 'empleado_id', 'tiene_huella', 'tiene_rostro', 'tiene_tarjeta', 'sincronizado_at'];

    protected function casts(): array
    {
        return [
            'tiene_huella' => 'boolean',
            'tiene_rostro' => 'boolean',
            'tiene_tarjeta' => 'boolean',
            'sincronizado_at' => 'datetime',
        ];
    }

    public function biometrico(): BelongsTo
    {
        return $this->belongsTo(Biometrico::class);
    }

    public function empleado(): BelongsTo
    {
        return $this->belongsTo(Empleado::class);
    }
}
