<?php

namespace App\Enums;

enum CategoriaDocumento: string
{
    use EnumConEtiqueta;

    case Personal = 'personal';
    case Academico = 'academico';
    case Laboral = 'laboral';
    case Contractual = 'contractual';

    private const ETIQUETAS = [
        'personal' => 'Personal',
        'academico' => 'Académico',
        'laboral' => 'Laboral',
        'contractual' => 'Contractual',
    ];
}
