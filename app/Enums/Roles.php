<?php

namespace App\Enums;

enum Roles: string
{
    case Teacher = 'teacher';
    case Student = 'student';
    case Institute = 'institute';

    public static function toArray(): array
    {
        return array_column(self::cases(), 'value');
    }
}
