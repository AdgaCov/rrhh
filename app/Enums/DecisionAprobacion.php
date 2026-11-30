<?php

namespace App\Enums;

enum DecisionAprobacion: string
{
    use EnumConEtiqueta;

    case Aprobada = 'aprobada';
    case Rechazada = 'rechazada';

    private const ETIQUETAS = [
        'aprobada' => 'Aprobada',
        'rechazada' => 'Rechazada',
    ];
}
