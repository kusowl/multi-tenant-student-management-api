<?php

namespace App\Exceptions\V1\Otp;

use Throwable;

class OtpInvalidException extends \Exception
{
    public function __construct(string $message = 'Invalid OTP.', int $code = 0, ?Throwable $previous = null)
    {
        parent::__construct($message, $code, $previous);
    }
}
