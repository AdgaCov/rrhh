<?php

namespace App\Enums;

enum EstadoEmpleado: string
{
    use EnumConEtiqueta;

    case Activo = 'activo';
    case Suspendido = 'suspendido';
    case Baja = 'baja';

    private const ETIQUETAS = [
        'activo' => 'Activo',
        'suspendido' => 'Suspendido',
        'baja' => 'Baja',
    ];
}
