<?php

namespace App\Models;

use App\Models\Concerns\RegistraAuditoria;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Sede extends Model
{
    use HasFactory, RegistraAuditoria;

    protected $table = 'sedes';

    protected $fillable = ['nombre', 'direccion', 'departamento', 'activo'];

    protected function casts(): array
    {
        return ['activo' => 'boolean'];
    }

    public function unidades(): HasMany
    {
        return $this->hasMany(Unidad::class);
    }

    public function empleados(): HasMany
    {
        return $this->hasMany(Empleado::class);
    }

    public function biometricos(): HasMany
    {
        return $this->hasMany(Biometrico::class);
    }
}
