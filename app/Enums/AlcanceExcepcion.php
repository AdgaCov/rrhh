<?php

namespace App\Enums;

enum AlcanceExcepcion: string
{
    use EnumConEtiqueta;

    case General = 'general';
    case Sede = 'sede';
    case Unidad = 'unidad';
    case Empleado = 'empleado';

    private const ETIQUETAS = [
        'general' => 'General',
        'sede' => 'Sede',
        'unidad' => 'Unidad',
        'empleado' => 'Empleado',
    ];
}
