<?php

namespace App\Models;

use App\Models\Concerns\RegistraAuditoria;
use Database\Factories\UserFactory;
use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Laravel\Fortify\Contracts\PasskeyUser;
use Laravel\Fortify\PasskeyAuthenticatable;
use Laravel\Fortify\TwoFactorAuthenticatable;
use Spatie\Permission\Traits\HasRoles;

/**
 * Cuenta de acceso. Cada empleado tiene como máximo un usuario; empleado_id es
 * nulo solo para la cuenta técnica de administración.
 */
class User extends Authenticatable implements PasskeyUser
{
    /** @use HasFactory<UserFactory> */
    use HasFactory, HasRoles, Notifiable, PasskeyAuthenticatable, RegistraAuditoria, SoftDeletes, TwoFactorAuthenticatable;

    /** Intentos fallidos antes del bloqueo temporal. */
    public const MAX_INTENTOS = 5;

    /** Minutos que dura el bloqueo temporal. */
    public const MINUTOS_BLOQUEO = 15;

    protected $table = 'users';

    protected $fillable = [
        'empleado_id', 'username', 'email', 'password',
        'debe_cambiar_password', 'activo',
    ];

    protected $hidden = [
        'password', 'remember_token', 'two_factor_secret', 'two_factor_recovery_codes',
        'intentos_fallidos', 'bloqueado_hasta',
    ];

    protected $appends = ['name'];

    protected function casts(): array
    {
        return [
            'password' => 'hashed',
            'debe_cambiar_password' => 'boolean',
            'activo' => 'boolean',
            'intentos_fallidos' => 'integer',
            'bloqueado_hasta' => 'datetime',
            'ultimo_acceso_at' => 'datetime',
            'two_factor_confirmed_at' => 'datetime',
        ];
    }

    public function empleado(): BelongsTo
    {
        return $this->belongsTo(Empleado::class);
    }

    /** Nombre para mostrar: el del empleado o, en la cuenta técnica, el usuario. */
    protected function name(): Attribute
    {
        return Attribute::get(fn () => $this->empleado?->nombre_completo ?: $this->username);
    }

    public function estaBloqueado(): bool
    {
        return $this->bloqueado_hasta !== null && $this->bloqueado_hasta->isFuture();
    }

    public function registrarIntentoFallido(): void
    {
        $this->intentos_fallidos++;

        if ($this->intentos_fallidos >= self::MAX_INTENTOS) {
            $this->bloqueado_hasta = now()->addMinutes(self::MINUTOS_BLOQUEO);
            $this->intentos_fallidos = 0;
        }

        $this->saveQuietly();
    }

    public function registrarAccesoExitoso(): void
    {
        $this->forceFill([
            'intentos_fallidos' => 0,
            'bloqueado_hasta' => null,
            'ultimo_acceso_at' => now(),
        ])->saveQuietly();
    }

    /** Empleado jefe de al menos una unidad: ve las boletas pendientes de su unidad. */
    public function esJefe(): bool
    {
        return $this->empleado_id !== null
            && Unidad::where('jefe_empleado_id', $this->empleado_id)->exists();
    }
}
