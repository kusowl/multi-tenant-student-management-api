<?php

namespace Tests\Feature\Auth;

use App\Models\User;
use Illuminate\Auth\Events\Registered;
use Illuminate\Auth\Events\Verified;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Event;
use Illuminate\Support\Facades\URL;
use Tests\TestCase;

class RegisterTest extends TestCase
{
    use RefreshDatabase;

    public function test_user_can_register_and_email_is_sent(): void
    {
        Event::fake();

        $response = $this->postJson('/api/v1/register', [
            'name' => 'Kushal',
            'email' => 'kushal@example.com',
            'password' => 'password',
            'password_confirmation' => 'password',
        ]);

        $response->assertStatus(201)
            ->assertJsonStructure(['user' => ['id', 'email', 'name']]);

        // This ensures email notification event is sent
        Event::assertDispatched(Registered::class);

        $this->assertDatabaseHas('users', [
            'email' => 'kushal@example.com',
            'email_verified_at' => null,
        ]);
    }

    public function test_resend_verification_link_for_existing_user(): void
    {
        $user = User::factory()->create(['email_verified_at' => null]);

        Event::fake();

        $response = $this->postJson('/api/v1/email/verify/resend', [
            'email' => $user->email,
        ]);

        $response->assertStatus(200)
            ->assertJson(['message' => 'If your account exists, we have sent a verification link.']);

        Event::assertDispatched(Registered::class);
    }

    public function test_generic_response_for_non_existing_user(): void
    {
        $response = $this->postJson('/api/v1/email/verify/resend', [
            'email' => 'notfound@example.com',
        ]);

        $response->assertStatus(200)
            ->assertJson(['message' => 'If your account exists, we have sent a verification link.']);
    }

    /** @test */
    public function user_can_verify_email_with_valid_payload()
    {
        Event::fake();

        $user = User::factory()->create([
            'email_verified_at' => null,
            'is_verified' => false,
        ]);

        $expiresAt = now()->addMinutes(60);
        $url = URL::temporarySignedRoute(
            'verification.verify',
            $expiresAt,
            [
                'id' => $user->id,
                'hash' => sha1($user->getEmailForVerification()),
            ]
        );

        $query = parse_url($url, PHP_URL_QUERY);
        parse_str($query, $params);

        $response = $this->postJson('/api/v1/email/verify', [
            'id' => $user->id,
            'hash' => $params['hash'] ?? sha1($user->getEmailForVerification()),
            'expires' => $params['expires'],
            'signature' => $params['signature'],
        ]);

        $response->assertOk()
            ->assertJson(['message' => 'Email verified successfully.']);

        $this->assertNotNull($user->fresh()->email_verified_at);
        $this->assertTrue((bool) $user->fresh()->is_verified);

        Event::assertDispatched(Verified::class);
    }

    /** @test */
    public function it_rejects_expired_link()
    {
        $user = User::factory()->create([
            'email_verified_at' => null,
            'is_verified' => false,
        ]);

        $expiredTime = now()->subMinutes(5)->timestamp;

        $response = $this->postJson('/api/v1/email/verify', [
            'id' => $user->id,
            'hash' => sha1($user->getEmailForVerification()),
            'expires' => $expiredTime,
            'signature' => 'fake-signature',
        ]);

        $response->assertStatus(410)
            ->assertJson(['message' => 'Link expired.']);
    }

    /** @test */
    public function it_rejects_invalid_user_id()
    {
        $response = $this->postJson('/api/v1/email/verify', [
            'id' => 9999,
            'hash' => 'invalidhash',
            'expires' => now()->addMinutes(60)->timestamp,
            'signature' => 'randomsig',
        ]);

        $response->assertStatus(422)
            ->assertJson(['message' => 'Invalid verification link.']);
    }
}
