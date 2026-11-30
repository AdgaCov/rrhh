<?php

namespace App\Models;

use App\Enums\OrigenMarcacion;
use App\Enums\TipoVerificacion;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use LogicException;

/**
 * Marcación cruda tal como llega del equipo. Nunca se edita ni se borra:
 * las correcciones se registran en correcciones_marcacion y solo pueden
 * marcarla como anulada.
 */
class Marcacion extends Model
{
    public const UPDATED_AT = null;

    protected $table = 'marcaciones';

    protected $fillable = [
        'biometrico_id', 'codigo_biometrico', 'empleado_id', 'fecha_hora',
        'tipo_verificacion', 'estado_equipo', 'origen', 'anulada', 'correccion_id',
    ];

    /** Campos que una corrección o el reconocimiento del código pueden cambiar. */
    private const CAMPOS_MODIFICABLES = ['anulada', 'correccion_id', 'empleado_id'];

    protected static function booted(): void
    {
        static::updating(function (self $m) {
            $prohibidos = array_diff(array_keys($m->getDirty()), self::CAMPOS_MODIFICABLES);
            if ($prohibidos) {
                throw new LogicException('Las marcaciones no se editan. Registre una corrección.');
            }
        });

        static::deleting(fn () => throw new LogicException('Las marcaciones no se borran. Registre una corrección de tipo anular.'));
    }

    protected function casts(): array
    {
        return [
            'fecha_hora' => 'datetime',
            'tipo_verificacion' => TipoVerificacion::class,
            'origen' => OrigenMarcacion::class,
            'anulada' => 'boolean',
        ];
    }

    public function scopeValidas(Builder $query): Builder
    {
        return $query->where('anulada', false);
    }

    public function biometrico(): BelongsTo
    {
        return $this->belongsTo(Biometrico::class);
    }

    public function empleado(): BelongsTo
    {
        return $this->belongsTo(Empleado::class);
    }

    public function correccion(): BelongsTo
    {
        return $this->belongsTo(CorreccionMarcacion::class, 'correccion_id');
    }
}
