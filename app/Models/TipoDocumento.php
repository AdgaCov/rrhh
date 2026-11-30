<?php

namespace App\Models;

use App\Enums\CategoriaDocumento;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class TipoDocumento extends Model
{
    protected $table = 'tipos_documento';

    protected $fillable = ['nombre', 'categoria', 'obligatorio', 'requiere_vencimiento', 'activo'];

    protected function casts(): array
    {
        return [
            'categoria' => CategoriaDocumento::class,
            'obligatorio' => 'boolean',
            'requiere_vencimiento' => 'boolean',
            'activo' => 'boolean',
        ];
    }

    public function documentos(): HasMany
    {
        return $this->hasMany(DocumentoEmpleado::class);
    }
}
