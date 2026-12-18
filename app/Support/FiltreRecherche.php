<?php

namespace App\Support;

final class FiltreRecherche
{
    public static function motif(string $terme): string
    {
        return '%'.self::terme($terme).'%';
    }

    public static function terme(mixed $valeur): string
    {
        return is_string($valeur) ? trim($valeur) : '';
    }
}
