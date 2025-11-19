<?php

namespace App\Enums;

use App\Enums\traits\ToArray;

enum Roles: string
{
    use ToArray;
    case Teacher = 'teacher';
    case Student = 'student';
    case Institute = 'institute';
}
