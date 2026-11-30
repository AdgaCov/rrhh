<?php

namespace App\Enums;

enum OrigenMarcacion: string
{
    use EnumConEtiqueta;

    case Dispositivo = 'dispositivo';
    case Manual = 'manual';
    case Importacion = 'importacion';

    private const ETIQUETAS = [
        'dispositivo' => 'Dispositivo',
        'manual' => 'Manual',
        'importacion' => 'Importación',
    ];
}
