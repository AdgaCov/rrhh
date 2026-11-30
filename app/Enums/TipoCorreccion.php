<?php

namespace App\Enums;

enum TipoCorreccion: string
{
    use EnumConEtiqueta;

    case Agregar = 'agregar';
    case Anular = 'anular';

    private const ETIQUETAS = [
        'agregar' => 'Agregar marcación',
        'anular' => 'Anular marcación',
    ];
}
