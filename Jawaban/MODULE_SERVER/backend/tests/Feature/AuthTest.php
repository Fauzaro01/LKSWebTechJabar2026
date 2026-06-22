<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class AuthTest extends TestCase
{
    use RefreshDatabase;

    public function test_user_can_register_with_valid_data(): void
    {
        $response = $this->postJson('/api/register', [
            'name' => 'Budi',
            'email' => 'budi@tripplanner.id',
            'password' => 'secret123',
        ]);

        $response->assertCreated()
            ->assertJson([
                'status' => 'success',
                'message' => 'Registration successful',
            ])
            ->assertJsonStructure([
                'data' => ['id', 'name', 'email', 'created_at', 'updated_at', 'token'],
            ]);

        $this->assertDatabaseHas('users', ['email' => 'budi@tripplanner.id']);
    }

    public function test_registration_fails_with_invalid_field(): void
    {
        $response = $this->postJson('/api/register', [
            'name' => '',
            'email' => 'not-an-email',
            'password' => '123',
        ]);

        $response->assertStatus(422)
            ->assertJson([
                'status' => 'error',
                'message' => 'Invalid field',
            ])
            ->assertJsonValidationErrors(['name', 'email', 'password']);
    }

    public function test_registration_fails_with_duplicate_email(): void
    {
        User::factory()->create(['email' => 'taken@tripplanner.id']);

        $response = $this->postJson('/api/register', [
            'name' => 'Someone',
            'email' => 'taken@tripplanner.id',
            'password' => 'secret123',
        ]);

        $response->assertStatus(422)->assertJsonValidationErrors(['email']);
    }

    public function test_user_can_login_with_correct_credentials(): void
    {
        User::factory()->create([
            'email' => 'budi@tripplanner.id',
            'password' => Hash::make('secret123'),
        ]);

        $response = $this->postJson('/api/login', [
            'email' => 'budi@tripplanner.id',
            'password' => 'secret123',
        ]);

        $response->assertOk()
            ->assertJson([
                'status' => 'success',
                'message' => 'Login successful',
            ])
            ->assertJsonStructure([
                'data' => ['id', 'name', 'email', 'created_at', 'updated_at', 'token'],
            ]);
    }

    public function test_login_fails_with_wrong_password(): void
    {
        User::factory()->create([
            'email' => 'budi@tripplanner.id',
            'password' => Hash::make('secret123'),
        ]);

        $response = $this->postJson('/api/login', [
            'email' => 'budi@tripplanner.id',
            'password' => 'wrong-password',
        ]);

        $response->assertStatus(401)
            ->assertJson([
                'status' => 'error',
                'message' => 'Username or password incorrect',
            ]);
    }

    public function test_login_fails_with_unknown_email(): void
    {
        $response = $this->postJson('/api/login', [
            'email' => 'nobody@tripplanner.id',
            'password' => 'whatever',
        ]);

        $response->assertStatus(401)
            ->assertJson(['status' => 'error', 'message' => 'Username or password incorrect']);
    }

    public function test_authenticated_user_can_logout(): void
    {
        $user = User::factory()->create();
        $token = $user->createToken('test-device');

        $response = $this->withHeader('Authorization', 'Bearer '.$token->plainTextToken)
            ->postJson('/api/logout');

        $response->assertOk()
            ->assertJson(['status' => 'success', 'message' => 'Logout successful']);

        $this->assertDatabaseMissing('personal_access_tokens', ['id' => $token->accessToken->id]);
    }

    public function test_logout_only_revokes_the_current_device_token(): void
    {
        $user = User::factory()->create();
        $tokenA = $user->createToken('device-a');
        $tokenB = $user->createToken('device-b');

        $this->withHeader('Authorization', 'Bearer '.$tokenA->plainTextToken)
            ->postJson('/api/logout')
            ->assertOk();

        $this->assertDatabaseMissing('personal_access_tokens', ['id' => $tokenA->accessToken->id]);
        $this->assertDatabaseHas('personal_access_tokens', ['id' => $tokenB->accessToken->id]);
    }

    public function test_logout_requires_authentication(): void
    {
        $response = $this->postJson('/api/logout');

        $response->assertStatus(401)
            ->assertJson(['status' => 'error', 'message' => 'Unauthenticated.']);
    }
}
