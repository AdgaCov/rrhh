<?php

namespace App\Enums;

/**
 * Utilidades comunes para los enums de estado: etiqueta legible y
 * lista de opciones para formularios y filtros del frontend.
 */
trait EnumConEtiqueta
{
    public function label(): string
    {
        return self::ETIQUETAS[$this->value] ?? ucfirst(str_replace('_', ' ', $this->value));
    }

    /** @return list<string> */
    public static function valores(): array
    {
        return array_column(self::cases(), 'value');
    }

    /** @return list<array{value: string, label: string}> */
    public static function opciones(): array
    {
        return array_map(fn (self $c) => ['value' => $c->value, 'label' => $c->label()], self::cases());
    }
}
