<?php

declare(strict_types=1);

namespace App\Enums;

enum TruckBrand: string
{
    case Howo = 'Howo';
    case Shacman = 'Shacman';
    case Faw = 'FAW';
    case Foton = 'Foton';
    case Sitrak = 'Sitrak';
    case Weichai = 'Weichai';

    /** @return list<string> */
    public static function values(): array
    {
        return array_column(self::cases(), 'value');
    }
}
