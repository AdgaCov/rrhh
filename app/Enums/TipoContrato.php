<?php

namespace App\Enums;

enum TipoContrato: string
{
    use EnumConEtiqueta;

    case Planta = 'planta';
    case Eventual = 'eventual';
    case Consultoria = 'consultoria';

    private const ETIQUETAS = [
        'planta' => 'Planta',
        'eventual' => 'Eventual',
        'consultoria' => 'Consultoría',
    ];
}
