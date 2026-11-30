<?php

namespace App\Models;

use App\Enums\DecisionAprobacion;
use App\Enums\EtapaAprobacion;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

/** Cada decisión (jefe o RRHH) sobre una boleta. */
class BoletaAprobacion extends Model
{
    protected $table = 'boleta_aprobaciones';

    protected $fillable = ['boleta_id', 'etapa', 'user_id', 'decision', 'observacion', 'decidido_at'];

    protected function casts(): array
    {
        return [
            'etapa' => EtapaAprobacion::class,
            'decision' => DecisionAprobacion::class,
            'decidido_at' => 'datetime',
        ];
    }

    public function boleta(): BelongsTo
    {
        return $this->belongsTo(Boleta::class);
    }

    public function usuario(): BelongsTo
    {
        return $this->belongsTo(User::class, 'user_id');
    }
}
