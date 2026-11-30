<?php

namespace App\Models;

use App\Enums\EstadoCredencial;
use App\Models\Concerns\RegistraAuditoria;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

/**
 * Credencial con QR. Solo puede haber una vigente por empleado: como MariaDB
 * no tiene índices parciales, emitir() reemplaza la anterior en la misma transacción.
 */
class Credencial extends Model
{
    use RegistraAuditoria;

    protected $table = 'credenciales';

    protected $fillable = [
        'empleado_id', 'numero', 'codigo_verificacion', 'plantilla_id',
        'fecha_emision', 'fecha_vencimiento', 'estado', 'motivo_anulacion',
        'pdf_path', 'emitido_por',
    ];

    protected function casts(): array
    {
        return [
            'fecha_emision' => 'date',
            'fecha_vencimiento' => 'date',
            'estado' => EstadoCredencial::class,
        ];
    }

    public function empleado(): BelongsTo
    {
        return $this->belongsTo(Empleado::class);
    }

    public function plantilla(): BelongsTo
    {
        return $this->belongsTo(Plantilla::class);
    }

    public function emisor(): BelongsTo
    {
        return $this->belongsTo(User::class, 'emitido_por');
    }

    /**
     * Emite una credencial nueva y pasa la vigente anterior a "reemplazada".
     *
     * @param  array<string, mixed>  $datos  fecha_vencimiento, plantilla_id, etc.
     */
    public static function emitir(Empleado $empleado, User $emisor, array $datos): self
    {
        return DB::transaction(function () use ($empleado, $emisor, $datos) {
            static::where('empleado_id', $empleado->id)
                ->where('estado', EstadoCredencial::Vigente)
                ->lockForUpdate()
                ->update(['estado' => EstadoCredencial::Reemplazada]);

            return static::create([
                ...$datos,
                'empleado_id' => $empleado->id,
                'numero' => static::siguienteNumero(),
                'codigo_verificacion' => (string) Str::uuid(),
                'fecha_emision' => $datos['fecha_emision'] ?? now()->toDateString(),
                'estado' => EstadoCredencial::Vigente,
                'emitido_por' => $emisor->id,
            ]);
        });
    }

    /** Correlativo anual: CRED-2026-0001. */
    public static function siguienteNumero(): string
    {
        $prefijo = 'CRED-'.now()->year.'-';
        $ultimo = static::where('numero', 'like', $prefijo.'%')->lockForUpdate()->max('numero');
        $n = $ultimo ? ((int) substr($ultimo, strlen($prefijo))) + 1 : 1;

        return $prefijo.str_pad((string) $n, 4, '0', STR_PAD_LEFT);
    }
}
