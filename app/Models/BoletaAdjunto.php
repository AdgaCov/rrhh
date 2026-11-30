<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class BoletaAdjunto extends Model
{
    protected $table = 'boleta_adjuntos';

    protected $fillable = ['boleta_id', 'archivo_path', 'nombre_original', 'mime', 'subido_por'];

    protected $hidden = ['archivo_path'];

    public function boleta(): BelongsTo
    {
        return $this->belongsTo(Boleta::class);
    }

    public function subidoPor(): BelongsTo
    {
        return $this->belongsTo(User::class, 'subido_por');
    }
}
