<?php

namespace App\Models;

use App\Models\Concerns\RegistraAuditoria;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class TipoBoleta extends Model
{
    use RegistraAuditoria;

    protected $table = 'tipos_boleta';

    protected $fillable = [
        'codigo', 'nombre', 'con_goce', 'descuenta_vacacion', 'requiere_adjunto',
        'requiere_aprobacion_jefe', 'max_horas_mes', 'plantilla_id', 'activo',
    ];

    protected function casts(): array
    {
        return [
            'con_goce' => 'boolean',
            'descuenta_vacacion' => 'boolean',
            'requiere_adjunto' => 'boolean',
            'requiere_aprobacion_jefe' => 'boolean',
            'max_horas_mes' => 'integer',
            'activo' => 'boolean',
        ];
    }

    public function plantilla(): BelongsTo
    {
        return $this->belongsTo(Plantilla::class);
    }

    public function boletas(): HasMany
    {
        return $this->hasMany(Boleta::class);
    }
}
