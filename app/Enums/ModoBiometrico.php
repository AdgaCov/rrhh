<?php

namespace App\Enums;

enum ModoBiometrico: string
{
    use EnumConEtiqueta;

    case Push = 'push';
    case Pull = 'pull';

    private const ETIQUETAS = [
        'push' => 'Push (ADMS)',
        'pull' => 'Pull',
    ];
}
