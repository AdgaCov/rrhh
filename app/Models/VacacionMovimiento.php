<?php

namespace App\Models;

use App\Enums\TipoMovimientoVacacion;
use App\Models\Concerns\RegistraAuditoria;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use LogicException;

/**
 * Libro contable de vacaciones: el saldo es la suma de los movimientos.
 * Los movimientos no se editan ni se borran; para deshacer un consumo se
 * registra una reversión.
 */
class VacacionMovimiento extends Model
{
    use RegistraAuditoria;

    public const UPDATED_AT = null;

    protected $table = 'vacacion_movimientos';

    protected $fillable = ['empleado_id', 'gestion', 'tipo', 'dias', 'boleta_id', 'observacion', 'creado_por'];

    protected static function booted(): void
    {
        static::updating(fn () => throw new LogicException('Los movimientos de vacación no se editan. Registre un ajuste.'));
        static::deleting(fn () => throw new LogicException('Los movimientos de vacación no se borran. Registre una reversión.'));
    }

    protected function casts(): array
    {
        return [
            'gestion' => 'integer',
            'tipo' => TipoMovimientoVacacion::class,
            'dias' => 'decimal:2',
        ];
    }

    public function empleado(): BelongsTo
    {
        return $this->belongsTo(Empleado::class);
    }

    public function boleta(): BelongsTo
    {
        return $this->belongsTo(Boleta::class);
    }

    public function creador(): BelongsTo
    {
        return $this->belongsTo(User::class, 'creado_por');
    }
}
