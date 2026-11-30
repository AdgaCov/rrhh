<?php

namespace App\Enums;

enum EstadoComando: string
{
    use EnumConEtiqueta;

    case Pendiente = 'pendiente';
    case Enviado = 'enviado';
    case Ok = 'ok';
    case Error = 'error';

    private const ETIQUETAS = [
        'pendiente' => 'Pendiente',
        'enviado' => 'Enviado',
        'ok' => 'Ejecutado',
        'error' => 'Error',
    ];
}
