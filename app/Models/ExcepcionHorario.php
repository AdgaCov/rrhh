<?php

namespace App\Models;

use App\Enums\AlcanceExcepcion;
use App\Enums\TipoExcepcion;
use App\Models\Concerns\RegistraAuditoria;
use Carbon\CarbonInterface;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

/**
 * Cambio de horario para una fecha. Solo se llena la FK que corresponde al alcance.
 */
class ExcepcionHorario extends Model
{
    use RegistraAuditoria;

    protected $table = 'excepciones_horario';

    protected $fillable = [
        'fecha', 'tipo', 'hora_entrada', 'hora_salida', 'alcance',
        'sede_id', 'unidad_id', 'empleado_id', 'motivo', 'notificar', 'creado_por',
    ];

    protected function casts(): array
    {
        return [
            'fecha' => 'date',
            'tipo' => TipoExcepcion::class,
            'alcance' => AlcanceExcepcion::class,
            'notificar' => 'boolean',
        ];
    }

    public function sede(): BelongsTo
    {
        return $this->belongsTo(Sede::class);
    }

    public function unidad(): BelongsTo
    {
        return $this->belongsTo(Unidad::class);
    }

    public function empleado(): BelongsTo
    {
        return $this->belongsTo(Empleado::class);
    }

    public function creador(): BelongsTo
    {
        return $this->belongsTo(User::class, 'creado_por');
    }

    /**
     * Excepción que aplica a un empleado en una fecha, respetando la prioridad:
     * empleado → unidad → sede → general.
     */
    public static function aplicable(Empleado $empleado, CarbonInterface $fecha): ?self
    {
        $candidatas = static::whereDate('fecha', $fecha->toDateString())
            ->where(fn ($q) => $q
                ->where(fn ($q) => $q->where('alcance', AlcanceExcepcion::Empleado)->where('empleado_id', $empleado->id))
                ->orWhere(fn ($q) => $q->where('alcance', AlcanceExcepcion::Unidad)->where('unidad_id', $empleado->unidad_id))
                ->orWhere(fn ($q) => $q->where('alcance', AlcanceExcepcion::Sede)->where('sede_id', $empleado->sede_id))
                ->orWhere('alcance', AlcanceExcepcion::General))
            ->get();

        foreach ([AlcanceExcepcion::Empleado, AlcanceExcepcion::Unidad, AlcanceExcepcion::Sede, AlcanceExcepcion::General] as $alcance) {
            if ($e = $candidatas->firstWhere('alcance', $alcance)) {
                return $e;
            }
        }

        return null;
    }
}
