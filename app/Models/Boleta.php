<?php

namespace App\Models;

use App\Enums\EstadoBoleta;
use App\Models\Concerns\RegistraAuditoria;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;

/**
 * Boleta de permiso o vacación.
 * Estados: pendiente_jefe → pendiente_rrhh → aprobada | rechazada | anulada.
 */
class Boleta extends Model
{
    use RegistraAuditoria, SoftDeletes;

    protected $table = 'boletas';

    protected $fillable = [
        'numero', 'empleado_id', 'tipo_boleta_id', 'fecha_inicio', 'fecha_fin',
        'dias', 'horas', 'motivo', 'lugar', 'estado', 'pdf_path',
    ];

    protected function casts(): array
    {
        return [
            'fecha_inicio' => 'datetime',
            'fecha_fin' => 'datetime',
            'dias' => 'decimal:2',
            'horas' => 'decimal:2',
            'estado' => EstadoBoleta::class,
        ];
    }

    public function scopeAprobadas(Builder $query): Builder
    {
        return $query->where('estado', EstadoBoleta::Aprobada);
    }

    /** Boletas pendientes del jefe para las unidades que dirige el empleado. */
    public function scopePendientesDeJefe(Builder $query, Empleado $jefe): Builder
    {
        return $query->where('estado', EstadoBoleta::PendienteJefe)
            ->whereHas('empleado', fn ($q) => $q->whereIn('unidad_id', $jefe->unidadesACargo()->select('id')));
    }

    public function empleado(): BelongsTo
    {
        return $this->belongsTo(Empleado::class);
    }

    public function tipo(): BelongsTo
    {
        return $this->belongsTo(TipoBoleta::class, 'tipo_boleta_id');
    }

    public function adjuntos(): HasMany
    {
        return $this->hasMany(BoletaAdjunto::class);
    }

    public function aprobaciones(): HasMany
    {
        return $this->hasMany(BoletaAprobacion::class)->orderBy('decidido_at');
    }

    public function vacacionMovimientos(): HasMany
    {
        return $this->hasMany(VacacionMovimiento::class);
    }

    /** Estado inicial según el tipo: si no requiere jefe, pasa directo a RRHH. */
    public static function estadoInicial(TipoBoleta $tipo): EstadoBoleta
    {
        return $tipo->requiere_aprobacion_jefe ? EstadoBoleta::PendienteJefe : EstadoBoleta::PendienteRrhh;
    }

    /** Correlativo anual: BOL-2026-00123. */
    public static function siguienteNumero(): string
    {
        $prefijo = 'BOL-'.now()->year.'-';
        $ultimo = static::withTrashed()->where('numero', 'like', $prefijo.'%')->lockForUpdate()->max('numero');
        $n = $ultimo ? ((int) substr($ultimo, strlen($prefijo))) + 1 : 1;

        return $prefijo.str_pad((string) $n, 5, '0', STR_PAD_LEFT);
    }
}
