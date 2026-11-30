<?php

namespace App\Models;

use App\Models\Concerns\RegistraAuditoria;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Cache;

/** Parámetros del sistema (tolerancia por defecto, correo de RRHH, día de cierre…). */
class Configuracion extends Model
{
    use RegistraAuditoria;

    protected $table = 'configuraciones';

    protected $fillable = ['clave', 'valor', 'descripcion'];

    protected static function booted(): void
    {
        static::saved(fn (self $c) => Cache::forget('config:'.$c->clave));
        static::deleted(fn (self $c) => Cache::forget('config:'.$c->clave));
    }

    public static function valor(string $clave, mixed $default = null): mixed
    {
        return Cache::rememberForever('config:'.$clave, fn () => static::where('clave', $clave)->value('valor')) ?? $default;
    }
}
