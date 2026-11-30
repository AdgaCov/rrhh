<?php

namespace App\Enums;

enum TipoVerificacion: string
{
    use EnumConEtiqueta;

    case Huella = 'huella';
    case Rostro = 'rostro';
    case Tarjeta = 'tarjeta';
    case Clave = 'clave';

    private const ETIQUETAS = [
        'huella' => 'Huella',
        'rostro' => 'Rostro',
        'tarjeta' => 'Tarjeta',
        'clave' => 'Clave',
    ];
}
