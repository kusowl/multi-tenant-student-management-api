<?php

namespace App\Enums;

use App\Enums\traits\ToArray;

enum BatchPermissions: string
{
    use ToArray;
    case CreateBatch = 'create batch';
    case EditBatch = 'edit batch';
    case DeleteBatch = 'delete batch';
}
