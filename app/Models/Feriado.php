<?php

namespace App\Models;

use App\Enums\AlcanceFeriado;
use App\Models\Concerns\RegistraAuditoria;
use Carbon\CarbonInterface;
use Illuminate\Database\Eloquent\Model;

/** Día completo no laborable. Si solo se sale más temprano, es una excepción de horario. */
class Feriado extends Model
{
    use RegistraAuditoria;

    protected $table = 'feriados';

    protected $fillable = ['fecha', 'nombre', 'alcance', 'departamento'];

    protected function casts(): array
    {
        return [
            'fecha' => 'date',
            'alcance' => AlcanceFeriado::class,
        ];
    }

    /** Feriado que aplica a un empleado de la sede dada (nacional, institucional o de su departamento). */
    public static function aplicable(CarbonInterface $fecha, Sede $sede): ?self
    {
        return static::whereDate('fecha', $fecha->toDateString())
            ->where(fn ($q) => $q
                ->whereIn('alcance', [AlcanceFeriado::Nacional, AlcanceFeriado::Institucional])
                ->orWhere(fn ($q) => $q
                    ->where('alcance', AlcanceFeriado::Departamental)
                    ->where('departamento', $sede->departamento)))
            ->first();
    }
}
