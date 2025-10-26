<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AuthTest extends TestCase
{
    use RefreshDatabase;

    /** @test */
    public function user_can_register_with_valid_data()
    {
        // Given: valid user data
        $userData = $this->getValidUserData([
            'email' => 'test@gmail.com'
        ]);

        // When: sending registration request
        $response = $this->postJson('/api/auth/register', $userData);

        // Then: check successful registration
        $response->assertStatus(201)
                ->assertJsonStructure([
                    'success',
                    'message',
                    'data' => [
                        'user' => [
                            'id',
                            'email',
                            'first_name',
                            'last_name',
                            'full_name',
                            'initials'
                        ],
                        'token',
                        'token_type',
                        'expires_in'
                    ]
                ]);

        $this->assertDatabaseHas('users', [
            'email' => 'test@gmail.com',
            'first_name' => 'Ahmed',
            'last_name' => 'Mohamed'
        ]);
    }

    /** @test */
    public function user_cannot_register_with_invalid_email()
    {
        // Given: invalid email
        $userData = [
            'first_name' => 'Ahmed',
            'last_name' => 'Mohamed',
            'email' => 'invalid-email',
            'phone' => '01234567890',
            'password' => 'password123'
        ];

        // When: sending registration request
        $response = $this->postJson('/api/auth/register', $userData);

        // Then: check validation error
        $response->assertStatus(422)
                ->assertJsonValidationErrors(['email']);
    }

    /** @test */
    public function user_cannot_register_with_short_password()
    {
        // Given: short password
        $userData = [
            'first_name' => 'Ahmed',
            'last_name' => 'Mohamed',
            'email' => 'ahmed@example.com',
            'phone' => '01234567890',
            'password' => '123'
        ];

        // When: sending registration request
        $response = $this->postJson('/api/auth/register', $userData);

        // Then: check validation error
        $response->assertStatus(422)
                ->assertJsonValidationErrors(['password']);
    }

    /** @test */
    public function user_can_login_with_valid_credentials()
    {
        // Given: existing user
        $user = User::factory()->create([
            'email' => 'test@example.com',
            'password' => 'password123'
        ]);

        // When: sending login request
        $response = $this->postJson('/api/auth/login', [
            'email' => 'test@example.com',
            'password' => 'password123'
        ]);

        // Then: check successful login
        $response->assertStatus(200)
                ->assertJsonStructure([
                    'success',
                    'message',
                    'data' => [
                        'user' => [
                            'id',
                            'email',
                            'first_name',
                            'last_name'
                        ],
                        'token',
                        'token_type',
                        'expires_in'
                    ]
                ]);
    }

    /** @test */
    public function user_cannot_login_with_invalid_credentials()
    {
        // Given: existing user
        User::factory()->create([
            'email' => 'test@example.com',
            'password' => 'password123'
        ]);

        // When: sending login with wrong password
        $response = $this->postJson('/api/auth/login', [
            'email' => 'test@example.com',
            'password' => 'wrongpassword'
        ]);

        // Then: check login failed
        $response->assertStatus(401)
                ->assertJson([
                    'success' => false,
                    'message' => 'Invalid credentials'
                ]);
    }

    /** @test */
    public function user_can_refresh_token()
    {
        // Given: authenticated user
        $user = User::factory()->create();
        $token = auth()->login($user);

        // When: sending refresh token request
        $response = $this->withHeaders([
            'Authorization' => 'Bearer ' . $token
        ])->postJson('/api/auth/refresh-token');

        // Then: check token refreshed
        $response->assertStatus(200)
                ->assertJsonStructure([
                    'success',
                    'message',
                    'data' => [
                        'access_token',
                        'token_type',
                        'expires_in'
                    ]
                ]);
    }

    /** @test */
    public function user_cannot_refresh_token_without_authentication()
    {
        // When: sending refresh token without auth
        $response = $this->postJson('/api/auth/refresh-token');

        // Then: check unauthorized
        $response->assertStatus(401);
    }
}