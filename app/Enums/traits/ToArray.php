<?php

namespace App\Enums\traits;

trait ToArray
{
    public static function toArray(): array
    {
        return array_column(self::cases(), 'value');
    }
}
