<?php

namespace App\Enums;

enum TipoPlantilla: string
{
    use EnumConEtiqueta;

    case Boleta = 'boleta';
    case Credencial = 'credencial';
    case ImportacionEmpleados = 'importacion_empleados';
    case ImportacionMarcaciones = 'importacion_marcaciones';

    private const ETIQUETAS = [
        'boleta' => 'Boleta',
        'credencial' => 'Credencial',
        'importacion_empleados' => 'Importación de empleados',
        'importacion_marcaciones' => 'Importación de marcaciones',
    ];
}
