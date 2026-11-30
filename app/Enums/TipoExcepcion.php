<?php

namespace App\Enums;

enum TipoExcepcion: string
{
    use EnumConEtiqueta;

    case SalidaAnticipada = 'salida_anticipada';
    case IngresoTardio = 'ingreso_tardio';
    case HorarioEspecial = 'horario_especial';
    case NoLaborable = 'no_laborable';

    private const ETIQUETAS = [
        'salida_anticipada' => 'Salida anticipada',
        'ingreso_tardio' => 'Ingreso tardío',
        'horario_especial' => 'Horario especial',
        'no_laborable' => 'No laborable',
    ];
}
