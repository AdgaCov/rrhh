<?php

namespace App\Models;

use App\Enums\EstadoComando;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

/** Cola de órdenes para el equipo en modo ADMS (crear o borrar usuario, etc.). */
class BiometricoComando extends Model
{
    protected $table = 'biometrico_comandos';

    protected $fillable = ['biometrico_id', 'comando', 'estado', 'respuesta', 'enviado_at', 'respondido_at', 'creado_por'];

    protected function casts(): array
    {
        return [
            'estado' => EstadoComando::class,
            'enviado_at' => 'datetime',
            'respondido_at' => 'datetime',
        ];
    }

    public function biometrico(): BelongsTo
    {
        return $this->belongsTo(Biometrico::class);
    }

    public function creador(): BelongsTo
    {
        return $this->belongsTo(User::class, 'creado_por');
    }
}
