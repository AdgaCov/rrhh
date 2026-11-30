<?php

namespace App\Enums;

enum TipoMovimientoVacacion: string
{
    use EnumConEtiqueta;

    case Asignacion = 'asignacion';
    case Consumo = 'consumo';
    case Ajuste = 'ajuste';
    case Reversion = 'reversion';

    private const ETIQUETAS = [
        'asignacion' => 'Asignación',
        'consumo' => 'Consumo',
        'ajuste' => 'Ajuste',
        'reversion' => 'Reversión',
    ];
}
