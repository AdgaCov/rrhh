<?php

namespace App\Enums;

enum EstadoCredencial: string
{
    use EnumConEtiqueta;

    case Vigente = 'vigente';
    case Vencida = 'vencida';
    case Reemplazada = 'reemplazada';
    case Anulada = 'anulada';

    private const ETIQUETAS = [
        'vigente' => 'Vigente',
        'vencida' => 'Vencida',
        'reemplazada' => 'Reemplazada',
        'anulada' => 'Anulada',
    ];
}
