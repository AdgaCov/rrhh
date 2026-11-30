<?php

namespace App\Enums;

enum TipoMovimientoEmpleado: string
{
    use EnumConEtiqueta;

    case Ingreso = 'ingreso';
    case CambioCargo = 'cambio_cargo';
    case CambioUnidad = 'cambio_unidad';
    case Baja = 'baja';
    case Reincorporacion = 'reincorporacion';

    private const ETIQUETAS = [
        'ingreso' => 'Ingreso',
        'cambio_cargo' => 'Cambio de cargo',
        'cambio_unidad' => 'Cambio de unidad',
        'baja' => 'Baja',
        'reincorporacion' => 'Reincorporación',
    ];
}
