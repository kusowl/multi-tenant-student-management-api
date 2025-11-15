<?php

namespace Tests\Feature\V1\Profile;

use App\Enums\Roles;
use App\Models\User;
use Database\Seeders\RolesSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Laravel\Sanctum\Sanctum;
use Tests\TestCase;

class RoleControllerTest extends TestCase
{
    use RefreshDatabase;

    /** @test */
    public function guest_cannot_access_role_endpoint()
    {
        $response = $this->postJson('/api/v1/user/profile/roles', [
            'role' => Roles::Student->value,
        ]);

        $response->assertStatus(401);
    }

    /** @test */
    public function request_fails_with_422_if_role_is_missing_or_invalid()
    {
        $user = User::factory()->create();

        Sanctum::actingAs($user);

        // Missing role
        $response = $this->postJson('/api/v1/user/profile/roles', []);
        $response->assertStatus(422);

        // Invalid role
        $response = $this->postJson('/api/v1/user/profile/roles', [
            'role' => 'invalid_role',
        ]);
        $response->assertStatus(422);
    }

    /** @test */
    public function user_without_role_can_assign_role_successfully()
    {
        $user = User::factory()->create();

        Sanctum::actingAs($user);

        $response = $this->postJson('/api/v1/user/profile/roles', [
            'role' => Roles::Student->value,
        ]);

        $response->assertStatus(201)
            ->assertJson([
                'message' => 'Assigned role to the user',
            ]);

        $this->assertTrue($user->fresh()->hasRole(Roles::Student->value));
    }

    /** @test */
    public function user_cannot_assign_role_if_already_has_one()
    {
        $user = User::factory()->create();
        $user->assignRole(Roles::Teacher->value);

        Sanctum::actingAs($user);

        $response = $this->postJson('/api/v1/user/profile/roles', [
            'role' => Roles::Student->value,
        ]);

        // SaveRoleRequest::authorize() returns false → 403
        $response->assertStatus(403);
    }

    protected function setUp(): void
    {
        parent::setUp();

        $this->seed(RolesSeeder::class);
    }
}
