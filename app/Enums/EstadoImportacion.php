<?php

namespace App\Enums;

enum EstadoImportacion: string
{
    use EnumConEtiqueta;

    case Procesando = 'procesando';
    case Completada = 'completada';
    case ConErrores = 'con_errores';

    private const ETIQUETAS = [
        'procesando' => 'Procesando',
        'completada' => 'Completada',
        'con_errores' => 'Con errores',
    ];
}
