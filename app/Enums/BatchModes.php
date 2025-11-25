<?php

namespace App\Enums;

use App\Enums\traits\ToArray;

enum BatchModes: string
{
    use ToArray;
    case Offline = 'offline';
    case Online = 'online';
    case Hybrid = 'hybrid';
}
