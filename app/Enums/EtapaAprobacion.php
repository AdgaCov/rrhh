<?php

namespace App\Enums;

enum EtapaAprobacion: string
{
    use EnumConEtiqueta;

    case Jefe = 'jefe';
    case Rrhh = 'rrhh';

    private const ETIQUETAS = [
        'jefe' => 'Jefe inmediato',
        'rrhh' => 'RRHH',
    ];
}
