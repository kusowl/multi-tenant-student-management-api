<?php

namespace Feature\V1\Profile;

use App\Enums\Roles;
use App\Models\StudentProfile;
use App\Models\User;
use Database\Seeders\RolesSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class StudentProfileTest extends TestCase
{
    use RefreshDatabase;

    /** @test */
    public function guest_cannot_create_profile()
    {
        $response = $this->postJson('/api/v1/user/profile/students', []);
        $response->assertStatus(401);
    }

    /** @test */
    public function non_student_role_cannot_create_profile()
    {
        $user = User::factory()->create();
        $user->assignRole(Roles::Teacher->value); // Error role

        $this->actingAs($user, 'sanctum');

        $response = $this->postJson('/api/v1/user/profile/students', []);

        $response->assertStatus(403);
    }

    /** @test */
    public function it_returns_validation_errors_for_missing_fields()
    {
        $user = User::factory()->create();
        $user->assignRole(Roles::Student->value);

        $this->actingAs($user, 'sanctum');

        $response = $this->postJson('/api/v1/user/profile/students', []);

        $response->assertStatus(422)
            ->assertJsonValidationErrors(['dob', 'gender', 'phone', 'address', 'grade', 'school', 'parentName', 'parentPhone']);
    }

    /** @test */
    public function dob_must_be_before_today()
    {
        $user = User::factory()->create();
        $user->assignRole(Roles::Student->value);

        $this->actingAs($user, 'sanctum');

        $response = $this->postJson('/api/v1/user/profile/students', [
            'dob' => '2999-01-01',
            'gender' => 'male',
            'phone' => '111',
            'address' => 'abc',
            'grade' => '10',
            'school' => 'ABC SCHOOL',
            'parentName' => 'John',
            'parentPhone' => '222',
        ]);

        $response->assertStatus(422)
            ->assertJsonValidationErrors('dob');
    }

    /** @test */
    public function gender_must_be_valid()
    {
        $user = User::factory()->create();
        $user->assignRole(Roles::Student->value);

        $this->actingAs($user, 'sanctum');

        $response = $this->postJson('/api/v1/user/profile/students', [
            'dob' => '2000-01-01',
            'gender' => 'invalid',
            'phone' => '111',
            'address' => 'abc',
            'grade' => '10',
            'school' => 'ABC SCHOOL',
            'parentName' => 'John',
            'parentPhone' => '222',
        ]);

        $response->assertStatus(422)
            ->assertJsonValidationErrors('gender');
    }

    /** @test */
    public function student_can_create_profile()
    {
        $user = User::factory()->create();
        $user->assignRole(Roles::Student->value);

        $this->actingAs($user, 'sanctum');

        $payload = [
            'dob' => '2010-05-01',
            'gender' => 'male',
            'phone' => '9876543210',
            'address' => 'Some address',
            'grade' => '10',
            'school' => 'ABC SCHOOL',
            'parentName' => 'Parent Name',
            'parentPhone' => '111222333',
        ];

        $response = $this->postJson('/api/v1/user/profile/students', $payload);

        $response->assertStatus(201)
            ->assertJsonStructure([
                'profile' => [
                    'id',
                    'dob',
                    'gender',
                    'phone',
                    'address',
                    'grade',
                    'school',
                    'parentName',
                    'parentPhone',
                ],
                'message',
            ]);

        $this->assertDatabaseHas('student_profiles', [
            'user_id' => $user->id,
            'parent_name' => 'Parent Name',
        ]);
    }

    /** @test */
    public function it_returns_correct_resource_format()
    {
        $user = User::factory()->create();
        $user->assignRole(Roles::Student->value);

        $profile = StudentProfile::factory()->create(['user_id' => $user->id]);

        $this->actingAs($user, 'sanctum');

        $response = $this->getJson("/api/v1/user/profile/students/{$profile->id}");

        $response->assertOk()
            ->assertJsonStructure([
                'profile' => [
                    'id',
                    'image',
                    'dob',
                    'gender',
                    'phone',
                    'address',
                    'grade',
                    'school',
                    'parentName',
                    'parentPhone',
                ],
            ]);
    }

    /** @test */
    public function user_cannot_create_two_profiles()
    {
        $user = User::factory()->create();
        $user->assignRole(Roles::Student->value);

        StudentProfile::factory()->create([
            'user_id' => $user->id,
        ]);

        $this->actingAs($user, 'sanctum');

        $response = $this->postJson('/api/v1/user/profile/students', [
            'dob' => '2005-01-01',
            'gender' => 'female',
            'phone' => '123',
            'address' => 'abc',
            'grade' => '11',
            'school' => 'XYZ',
            'parentName' => 'Mom',
            'parentPhone' => '123456',
        ]);

        $response->assertStatus(409);
    }

    protected function setUp(): void
    {
        parent::setUp();

        $this->seed(RolesSeeder::class);
    }
}
