<?php

namespace App\Models;

use App\Enums\TipoPlantilla;
use App\Models\Concerns\RegistraAuditoria;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

/** Plantillas de documentos (boleta, credencial) y de Excel (importaciones). */
class Plantilla extends Model
{
    use RegistraAuditoria;

    protected $table = 'plantillas';

    protected $fillable = ['tipo', 'nombre', 'archivo_path', 'version', 'campos', 'activa', 'subido_por'];

    protected function casts(): array
    {
        return [
            'tipo' => TipoPlantilla::class,
            'campos' => 'array',
            'activa' => 'boolean',
        ];
    }

    public function subidoPor(): BelongsTo
    {
        return $this->belongsTo(User::class, 'subido_por');
    }
}
