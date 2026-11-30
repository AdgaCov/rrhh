<?php

namespace App\Models;

use App\Enums\EstadoCredencial;
use App\Enums\EstadoEmpleado;
use App\Enums\TipoContrato;
use App\Models\Concerns\RegistraAuditoria;
use Carbon\CarbonInterface;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Database\Eloquent\SoftDeletes;

/**
 * Tabla central del sistema. codigo_biometrico la une con el ZKTeco.
 * Las bajas se marcan con estado = baja; nunca se borran.
 */
class Empleado extends Model
{
    use HasFactory, RegistraAuditoria, SoftDeletes;

    protected $table = 'empleados';

    protected $fillable = [
        'codigo_biometrico', 'ci', 'ci_expedido',
        'nombres', 'apellido_paterno', 'apellido_materno', 'fecha_nacimiento',
        'telefono', 'email', 'direccion', 'foto_path',
        'sede_id', 'unidad_id', 'cargo_id',
        'tipo_contrato', 'fecha_ingreso', 'fecha_baja', 'motivo_baja', 'estado',
    ];

    protected $appends = ['nombre_completo'];

    protected function casts(): array
    {
        return [
            'fecha_nacimiento' => 'date',
            'fecha_ingreso' => 'date',
            'fecha_baja' => 'date',
            'tipo_contrato' => TipoContrato::class,
            'estado' => EstadoEmpleado::class,
        ];
    }

    protected function nombreCompleto(): Attribute
    {
        return Attribute::get(fn () => trim(implode(' ', array_filter([
            $this->nombres, $this->apellido_paterno, $this->apellido_materno,
        ]))));
    }

    public function scopeActivos(Builder $query): Builder
    {
        return $query->where('estado', EstadoEmpleado::Activo);
    }

    // --- Organización ---------------------------------------------------

    public function sede(): BelongsTo
    {
        return $this->belongsTo(Sede::class);
    }

    public function unidad(): BelongsTo
    {
        return $this->belongsTo(Unidad::class);
    }

    public function cargo(): BelongsTo
    {
        return $this->belongsTo(Cargo::class);
    }

    public function usuario(): HasOne
    {
        return $this->hasOne(User::class);
    }

    /** Unidades de las que este empleado es jefe. */
    public function unidadesACargo(): HasMany
    {
        return $this->hasMany(Unidad::class, 'jefe_empleado_id');
    }

    public function movimientos(): HasMany
    {
        return $this->hasMany(EmpleadoMovimiento::class)->orderByDesc('fecha');
    }

    // --- File y credenciales -------------------------------------------

    public function documentos(): HasMany
    {
        return $this->hasMany(DocumentoEmpleado::class);
    }

    public function credenciales(): HasMany
    {
        return $this->hasMany(Credencial::class);
    }

    public function credencialVigente(): HasOne
    {
        return $this->hasOne(Credencial::class)->where('estado', EstadoCredencial::Vigente);
    }

    // --- Biométricos, horarios y asistencia ------------------------------

    public function biometricos(): HasMany
    {
        return $this->hasMany(BiometricoEmpleado::class);
    }

    public function marcaciones(): HasMany
    {
        return $this->hasMany(Marcacion::class);
    }

    public function horarios(): HasMany
    {
        return $this->hasMany(EmpleadoHorario::class);
    }

    /** Asignación de horario que regía en la fecha dada. */
    public function horarioVigenteEn(CarbonInterface $fecha): ?EmpleadoHorario
    {
        return $this->horarios()
            ->where('vigente_desde', '<=', $fecha->toDateString())
            ->where(fn ($q) => $q->whereNull('vigente_hasta')->orWhere('vigente_hasta', '>=', $fecha->toDateString()))
            ->orderByDesc('vigente_desde')
            ->first();
    }

    public function asistencias(): HasMany
    {
        return $this->hasMany(AsistenciaDiaria::class);
    }

    // --- Boletas y vacaciones ------------------------------------------

    public function boletas(): HasMany
    {
        return $this->hasMany(Boleta::class);
    }

    public function vacacionMovimientos(): HasMany
    {
        return $this->hasMany(VacacionMovimiento::class);
    }

    /** El saldo es la suma de los movimientos del libro de vacaciones. */
    public function saldoVacaciones(?int $gestion = null): float
    {
        return (float) $this->vacacionMovimientos()
            ->when($gestion, fn ($q) => $q->where('gestion', $gestion))
            ->sum('dias');
    }
}
