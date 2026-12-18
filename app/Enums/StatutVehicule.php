<?php

namespace App\Enums;

enum StatutVehicule: string
{
    case Disponible = 'disponible';
    case EnReparation = 'reparation';

    public function libelle(): string
    {
        return match ($this) {
            self::Disponible => 'Disponible',
            self::EnReparation => 'En atelier',
        };
    }

    /**
     * @return list<string>
     */
    public static function valeurs(): array
    {
        return array_column(self::cases(), 'value');
    }
}
