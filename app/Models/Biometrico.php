<?php

namespace App\Models;

use App\Enums\ModoBiometrico;
use App\Models\Concerns\RegistraAuditoria;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

/** Equipo ZKTeco. En modo push (ADMS) se identifica por numero_serie. */
class Biometrico extends Model
{
    use RegistraAuditoria;

    /** Minutos sin contacto a partir de los cuales el panel muestra una alerta. */
    public const MINUTOS_SIN_CONTACTO_ALERTA = 30;

    protected $table = 'biometricos';

    protected $fillable = [
        'nombre', 'sede_id', 'numero_serie', 'modelo', 'ip', 'puerto', 'comm_key', 'modo',
        'ultimo_contacto_at', 'ultima_sincronizacion_at', 'activo',
    ];

    protected $hidden = ['comm_key'];

    protected function casts(): array
    {
        return [
            'modo' => ModoBiometrico::class,
            'puerto' => 'integer',
            'ultimo_contacto_at' => 'datetime',
            'ultima_sincronizacion_at' => 'datetime',
            'activo' => 'boolean',
        ];
    }

    public function sede(): BelongsTo
    {
        return $this->belongsTo(Sede::class);
    }

    public function enrolados(): HasMany
    {
        return $this->hasMany(BiometricoEmpleado::class);
    }

    public function comandos(): HasMany
    {
        return $this->hasMany(BiometricoComando::class);
    }

    public function marcaciones(): HasMany
    {
        return $this->hasMany(Marcacion::class);
    }

    public function sinContacto(): bool
    {
        return $this->activo && (
            ! $this->ultimo_contacto_at
            || $this->ultimo_contacto_at->lt(now()->subMinutes(self::MINUTOS_SIN_CONTACTO_ALERTA))
        );
    }
}
