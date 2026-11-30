<?php

namespace App\Models;

use App\Models\Concerns\RegistraAuditoria;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Unidad extends Model
{
    use HasFactory, RegistraAuditoria;

    protected $table = 'unidades';

    protected $fillable = ['nombre', 'sigla', 'unidad_padre_id', 'sede_id', 'jefe_empleado_id', 'activo'];

    protected function casts(): array
    {
        return ['activo' => 'boolean'];
    }

    public function padre(): BelongsTo
    {
        return $this->belongsTo(Unidad::class, 'unidad_padre_id');
    }

    public function hijas(): HasMany
    {
        return $this->hasMany(Unidad::class, 'unidad_padre_id');
    }

    public function sede(): BelongsTo
    {
        return $this->belongsTo(Sede::class);
    }

    /** El jefe aprueba las boletas de su unidad. No es un rol, es este campo. */
    public function jefe(): BelongsTo
    {
        return $this->belongsTo(Empleado::class, 'jefe_empleado_id');
    }

    public function empleados(): HasMany
    {
        return $this->hasMany(Empleado::class);
    }
}
