<?php

namespace App\Exceptions\V1\Otp;

use Throwable;

class OtpExpiredException extends \Exception
{
    public function __construct(string $message = 'OTP Expired.', int $code = 0, ?Throwable $previous = null)
    {
        parent::__construct($message, $code, $previous);
    }
}
