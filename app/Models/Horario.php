<?php

namespace App\Models;

use App\Models\Concerns\RegistraAuditoria;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Horario extends Model
{
    use RegistraAuditoria;

    protected $table = 'horarios';

    protected $fillable = ['nombre', 'tolerancia_entrada_min', 'tolerancia_salida_min', 'activo'];

    protected function casts(): array
    {
        return [
            'tolerancia_entrada_min' => 'integer',
            'tolerancia_salida_min' => 'integer',
            'activo' => 'boolean',
        ];
    }

    public function detalles(): HasMany
    {
        return $this->hasMany(HorarioDetalle::class)->orderBy('dia_semana');
    }

    public function asignaciones(): HasMany
    {
        return $this->hasMany(EmpleadoHorario::class);
    }

    /** Detalle para un día ISO (1 = lunes … 7 = domingo). */
    public function detalleDelDia(int $diaSemana): ?HorarioDetalle
    {
        return $this->detalles->firstWhere('dia_semana', $diaSemana);
    }
}
