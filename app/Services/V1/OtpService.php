<?php

namespace App\Services\V1;

use App\Exceptions\V1\Otp\OtpExpiredException;
use App\Exceptions\V1\Otp\OtpInvalidException;
use App\Models\User;
use App\Notifications\V1\SendOtpNotification;
use Illuminate\Support\Facades\Cache;

class OtpService
{
    public function sendOtp(User $user): void
    {
        $this->deleteOtp($user);

        $otp = $this->generateOtp();
        $this->storeOtp($user, $otp);

        // Notify otp by email
        $this->sendOtpMail($user, $otp);
    }

    private function deleteOtp(User $user): bool
    {
        return Cache::forget('otp_'.$user->id);
    }

    private function generateOtp(): int
    {
        return rand(100000, 999999);
    }

    private function storeOtp(User $user, int $otp): bool
    {
        return Cache::put(
            'otp_'.$user->id,
            $otp,
            now()->addMinutes((int) config('app.otp_lifespan'))
        );
    }

    private function sendOtpMail(User $user, int $otp): void
    {
        $user->notify(new SendOtpNotification($otp));
    }

    /**
     * @throws OtpExpiredException
     * @throws OtpInvalidException
     */
    public function verifyOtp(User $user, int $otp): void
    {
        $cachedOtp = Cache::get('otp_'.$user->id);

        if (! $cachedOtp) {
            throw new OtpExpiredException;
        }

        if ($cachedOtp != $otp) {
            throw new OtpInvalidException;
        }
        $this->deleteOtp($user);
    }
}
