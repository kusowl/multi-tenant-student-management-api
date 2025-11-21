<?php

namespace App\Enums;

use App\Enums\traits\ToArray;

enum BatchStatus: string
{
    use ToArray;
    case Running = 'running'; // Classes are going onm
    case Pending = 'pending'; // Classes have not been finalized yet
    case OnHold = 'on-hold'; // Classes will be going on but batch paused for some considerations
    case UnPosted = 'un-posted'; // Batch is not published for students
    case Cancelled = 'cancelled'; // Classed are not going on and all videos is unavailable to students
    case Suspended = 'suspended'; // No new classes but videos will be accessed
}
