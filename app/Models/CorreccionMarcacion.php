<?php

namespace App\Models;

use App\Enums\OrigenMarcacion;
use App\Enums\TipoCorreccion;
use App\Models\Concerns\RegistraAuditoria;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Support\Facades\DB;

/**
 * Corrección de marcación hecha por RRHH o Admin.
 * - agregar: crea una marcación con origen = manual.
 * - anular: deja la marcación original con anulada = true.
 * En ningún caso se borra nada.
 */
class CorreccionMarcacion extends Model
{
    use RegistraAuditoria;

    protected $table = 'correcciones_marcacion';

    protected $fillable = ['empleado_id', 'tipo', 'fecha_hora', 'marcacion_id', 'motivo', 'respaldo_path', 'creado_por'];

    protected function casts(): array
    {
        return [
            'tipo' => TipoCorreccion::class,
            'fecha_hora' => 'datetime',
        ];
    }

    public function empleado(): BelongsTo
    {
        return $this->belongsTo(Empleado::class);
    }

    /** Marcación anulada (solo tipo anular). */
    public function marcacion(): BelongsTo
    {
        return $this->belongsTo(Marcacion::class);
    }

    /** Marcación manual creada (solo tipo agregar). */
    public function marcacionCreada(): HasOne
    {
        return $this->hasOne(Marcacion::class, 'correccion_id')->where('origen', OrigenMarcacion::Manual);
    }

    public function creador(): BelongsTo
    {
        return $this->belongsTo(User::class, 'creado_por');
    }

    public static function agregar(Empleado $empleado, \DateTimeInterface $fechaHora, string $motivo, User $autor, ?string $respaldo = null): self
    {
        return DB::transaction(function () use ($empleado, $fechaHora, $motivo, $autor, $respaldo) {
            $correccion = static::create([
                'empleado_id' => $empleado->id,
                'tipo' => TipoCorreccion::Agregar,
                'fecha_hora' => $fechaHora,
                'motivo' => $motivo,
                'respaldo_path' => $respaldo,
                'creado_por' => $autor->id,
            ]);

            Marcacion::create([
                'biometrico_id' => null,
                'codigo_biometrico' => $empleado->codigo_biometrico,
                'empleado_id' => $empleado->id,
                'fecha_hora' => $fechaHora,
                'origen' => OrigenMarcacion::Manual,
                'correccion_id' => $correccion->id,
            ]);

            return $correccion;
        });
    }

    public static function anular(Marcacion $marcacion, string $motivo, User $autor, ?string $respaldo = null): self
    {
        return DB::transaction(function () use ($marcacion, $motivo, $autor, $respaldo) {
            $correccion = static::create([
                'empleado_id' => $marcacion->empleado_id,
                'tipo' => TipoCorreccion::Anular,
                'marcacion_id' => $marcacion->id,
                'motivo' => $motivo,
                'respaldo_path' => $respaldo,
                'creado_por' => $autor->id,
            ]);

            $marcacion->update(['anulada' => true, 'correccion_id' => $correccion->id]);

            return $correccion;
        });
    }
}
