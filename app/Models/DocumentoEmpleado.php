<?php

namespace App\Models;

use App\Models\Concerns\RegistraAuditoria;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Database\Eloquent\SoftDeletes;

/**
 * Documento del file. El archivo vive en el disco privado; solo se guarda la ruta.
 * Una nueva versión apunta a la anterior con reemplaza_id.
 */
class DocumentoEmpleado extends Model
{
    use RegistraAuditoria, SoftDeletes;

    protected $table = 'documentos_empleado';

    protected $fillable = [
        'empleado_id', 'tipo_documento_id', 'titulo',
        'archivo_path', 'nombre_original', 'mime', 'tamano_bytes', 'hash_sha256',
        'fecha_emision', 'fecha_vencimiento', 'version', 'reemplaza_id',
        'visible_empleado', 'subido_por', 'observacion',
    ];

    protected $hidden = ['archivo_path'];

    protected function casts(): array
    {
        return [
            'fecha_emision' => 'date',
            'fecha_vencimiento' => 'date',
            'visible_empleado' => 'boolean',
            'tamano_bytes' => 'integer',
            'version' => 'integer',
        ];
    }

    public function empleado(): BelongsTo
    {
        return $this->belongsTo(Empleado::class);
    }

    public function tipo(): BelongsTo
    {
        return $this->belongsTo(TipoDocumento::class, 'tipo_documento_id');
    }

    public function versionAnterior(): BelongsTo
    {
        return $this->belongsTo(DocumentoEmpleado::class, 'reemplaza_id');
    }

    public function versionSiguiente(): HasOne
    {
        return $this->hasOne(DocumentoEmpleado::class, 'reemplaza_id');
    }

    public function subidoPor(): BelongsTo
    {
        return $this->belongsTo(User::class, 'subido_por');
    }
}
