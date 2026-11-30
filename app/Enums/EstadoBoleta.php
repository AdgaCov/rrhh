<?php

namespace App\Enums;

enum EstadoBoleta: string
{
    use EnumConEtiqueta;

    case PendienteJefe = 'pendiente_jefe';
    case PendienteRrhh = 'pendiente_rrhh';
    case Aprobada = 'aprobada';
    case Rechazada = 'rechazada';
    case Anulada = 'anulada';

    private const ETIQUETAS = [
        'pendiente_jefe' => 'Pendiente del jefe',
        'pendiente_rrhh' => 'Pendiente de RRHH',
        'aprobada' => 'Aprobada',
        'rechazada' => 'Rechazada',
        'anulada' => 'Anulada',
    ];
}
