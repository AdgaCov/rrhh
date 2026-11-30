<?php

namespace App\Enums;

enum EstadoAsistencia: string
{
    use EnumConEtiqueta;

    case Presente = 'presente';
    case Atraso = 'atraso';
    case Falta = 'falta';
    case Incompleto = 'incompleto';
    case Permiso = 'permiso';
    case Vacacion = 'vacacion';
    case Feriado = 'feriado';
    case NoLaborable = 'no_laborable';

    private const ETIQUETAS = [
        'presente' => 'Presente',
        'atraso' => 'Atraso',
        'falta' => 'Falta',
        'incompleto' => 'Incompleto',
        'permiso' => 'Permiso',
        'vacacion' => 'Vacación',
        'feriado' => 'Feriado',
        'no_laborable' => 'No laborable',
    ];
}
