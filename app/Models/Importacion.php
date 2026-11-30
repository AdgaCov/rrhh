<?php

namespace App\Models;

use App\Enums\EstadoImportacion;
use App\Enums\TipoPlantilla;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

/** Registro de cada carga de Excel, con sus errores fila por fila. */
class Importacion extends Model
{
    protected $table = 'importaciones';

    protected $fillable = [
        'tipo', 'plantilla_id', 'archivo_path', 'estado',
        'total_filas', 'filas_ok', 'filas_error', 'errores', 'subido_por',
    ];

    protected function casts(): array
    {
        return [
            'tipo' => TipoPlantilla::class,
            'estado' => EstadoImportacion::class,
            'errores' => 'array',
        ];
    }

    public function plantilla(): BelongsTo
    {
        return $this->belongsTo(Plantilla::class);
    }

    public function subidoPor(): BelongsTo
    {
        return $this->belongsTo(User::class, 'subido_por');
    }
}
