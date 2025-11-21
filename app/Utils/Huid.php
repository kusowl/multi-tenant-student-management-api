<?php

namespace App\Utils;

use App\Models\Batch;
use Illuminate\Support\Str;

class Huid
{
    /**
     * Generate Code for batch
     *
     * @return array<string, int>
     */
    public static function batchCode(): array
    {
        $length = 6;
        $prefix = 'BT';
        $randPart = strtoupper(Str::random(3));
        $last = Batch::max('code_number') ?? 0;
        $incPart = $last + 1;

        return [self::builder($prefix, $randPart, $incPart), $incPart];
    }

    protected static function builder(string $prefix, string $randomPart, int $incrementalPart): string
    {
        return "#{$prefix}-{$randomPart}{$incrementalPart}";
    }
}
