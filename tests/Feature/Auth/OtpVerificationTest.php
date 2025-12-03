<?php

namespace Tests\Feature\Auth;

use App\Models\User;
use App\Notifications\V1\SendOtpNotification;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Notification;
use Tests\TestCase;

class OtpVerificationTest extends TestCase
{
    use RefreshDatabase;

    /** @test */
    public function user_can_register_and_otp_is_generated()
    {
        Notification::fake();

        $payload = [
            'name' => 'Test User',
            'email' => 'test@example.com',
            'password' => 'password',
            'password_confirmation' => 'password',
        ];

        $response = $this->postJson('/api/v1/register', $payload);

        $response->assertStatus(201);

        $user = User::first();

        $this->assertNotNull($user);

        // OTP should be stored in cache
        $this->assertTrue(Cache::has('otp_'.$user->id));

        // OTP Notification sent
        Notification::assertSentTo($user, SendOtpNotification::class);
    }

    /** @test */
    public function user_can_verify_correct_otp()
    {
        Notification::fake();

        $user = User::factory()->create([
            'is_verified' => false,
            'email_verified_at' => null,
        ]);

        $otp = 123456;

        Cache::put('otp_'.$user->id, $otp, now()->addMinutes(10));

        $response = $this->postJson('/api/v1/otp/verify', [
            'id' => $user->id,
            'otp' => $otp,
        ]);

        $response->assertStatus(200)
            ->assertJson(['message' => 'User verified successfully']);

        $user->refresh();

        $this->assertNotNull($user->email_verified_at);
        $this->assertEquals(1, $user->is_verified);
        $this->assertFalse(Cache::has('otp_'.$user->id)); // OTP cleared
    }

    /** @test */
    public function verification_fails_with_wrong_otp()
    {
        $user = User::factory()->create();

        Cache::put('otp_'.$user->id, 111111, now()->addMinutes(10));

        $response = $this->postJson('/api/v1/otp/verify', [
            'id' => $user->id,
            'otp' => 222222,
        ]);

        $response->assertStatus(422)
            ->assertJson(['message' => 'Invalid OTP']);
    }

    /** @test */
    public function verification_fails_when_otp_missing_or_expired()
    {
        $user = User::factory()->create();

        // No OTP in cache
        $response = $this->postJson('/api/v1/otp/verify', [
            'id' => $user->id,
            'otp' => 123456,
        ]);

        $response->assertStatus(410)
            ->assertJson(['message' => 'OTP expired']);
    }

    /** @test */
    public function user_can_request_resend_otp()
    {
        Notification::fake();

        $user = User::factory()->create([
            'email' => 'test@example.com',
            'is_verified' => false,
        ]);

        $response = $this->postJson('/api/v1/otp/resend', [
            'email' => 'test@example.com',
        ]);

        $response->assertStatus(200);

        Notification::assertSentTo($user, SendOtpNotification::class);

        $this->assertTrue(Cache::has('otp_'.$user->id));
    }

    /** @test */
    public function cannot_resend_otp_if_already_verified()
    {
        Notification::fake();

        $user = User::factory()->create([
            'email' => 'test@example.com',
            'is_verified' => true,
        ]);

        $response = $this->postJson('/api/v1/otp/resend', [
            'email' => 'test@example.com',
        ]);

        $response->assertStatus(400)
            ->assertJson(['message' => 'Email already verified']);
    }
}
