<?php

declare(strict_types=1);

namespace App\Enums;

enum FaultCodeType: string
{
    case Spn = 'SPN';
    case PCode = 'P-Code';
    case Blink = 'Blink';

    /** @return list<string> */
    public static function values(): array
    {
        return array_column(self::cases(), 'value');
    }
}
