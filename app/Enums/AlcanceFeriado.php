<?php

namespace App\Enums;

enum AlcanceFeriado: string
{
    use EnumConEtiqueta;

    case Nacional = 'nacional';
    case Departamental = 'departamental';
    case Institucional = 'institucional';

    private const ETIQUETAS = [
        'nacional' => 'Nacional',
        'departamental' => 'Departamental',
        'institucional' => 'Institucional',
    ];
}
