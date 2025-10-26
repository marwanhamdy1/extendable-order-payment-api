<?php

namespace Tests\Unit;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class UserTest extends TestCase
{
    use RefreshDatabase;

    /** @test */
    public function it_can_create_a_new_user()
    {
        // Given: user data
        $userData = [
            'first_name' => 'Ahmed',
            'last_name' => 'Mohamed',
            'email' => 'ahmed@example.com',
            'phone' => '01234567890',
            'password' => 'password123'
        ];

        // When: creating the user
        $user = User::create($userData);

        // Then: check user was created
        $this->assertDatabaseHas('users', [
            'email' => 'ahmed@example.com',
            'first_name' => 'Ahmed',
            'last_name' => 'Mohamed'
        ]);

        $this->assertEquals('Ahmed', $user->first_name);
        $this->assertEquals('Mohamed', $user->last_name);
    }

    /** @test */
    public function it_can_get_full_name()
    {
        // Given: existing user
        $user = User::factory()->create([
            'first_name' => 'Sara',
            'last_name' => 'Ali'
        ]);

        // When: getting full name
        $fullName = $user->full_name;

        // Then: check full name
        $this->assertEquals('Sara Ali', $fullName);
    }

    /** @test */
    public function it_can_get_user_initials()
    {
        // Given: existing user
        $user = User::factory()->create([
            'first_name' => 'Mohamed',
            'last_name' => 'Ahmed'
        ]);

        // When: getting initials
        $initials = $user->initials;

        // Then: check initials
        $this->assertEquals('MA', $initials);
    }

    /** @test */
    public function it_can_check_password()
    {
        // Given: user with password
        $user = User::factory()->create([
            'password' => 'mySecretPassword123'
        ]);

        // When: checking correct password
        $isCorrectPassword = $user->checkPassword('mySecretPassword123');

        // And: checking wrong password
        $isWrongPassword = $user->checkPassword('wrongPassword');

        // Then: check results
        $this->assertTrue($isCorrectPassword);
        $this->assertFalse($isWrongPassword);
    }

    /** @test */
    public function it_can_update_password()
    {
        // Given: existing user
        $user = User::factory()->create([
            'password' => 'oldPassword123'
        ]);

        // When: updating password
        $newPassword = 'newPassword456';
        $result = $user->updatePassword($newPassword);

        // Then: check update
        $this->assertTrue($result);
        $this->assertTrue($user->checkPassword($newPassword));
        $this->assertFalse($user->checkPassword('oldPassword123'));
    }

    /** @test */
    public function it_can_get_user_orders()
    {
        // Given: user with orders
        $user = User::factory()->create();
        $order1 = $user->orders()->create([
            'total' => 100.00,
            'status' => 'pending',
            'notes' => 'Test order'
        ]);
        $order2 = $user->orders()->create([
            'total' => 200.00,
            'status' => 'confirmed',
            'notes' => 'Another order'
        ]);

        // When: getting orders
        $orders = $user->orders;

        // Then: check orders
        $this->assertCount(2, $orders);
        $this->assertTrue($orders->contains($order1));
        $this->assertTrue($orders->contains($order2));
    }

    /** @test */
    public function password_is_automatically_hashed()
    {
        // Given: plain password
        $plainPassword = 'plainPassword123';

        // When: creating user
        $user = User::create([
            'first_name' => 'Test',
            'last_name' => 'User',
            'email' => 'test@example.com',
            'phone' => '01234567890',
            'password' => $plainPassword
        ]);

        // Then: check hashing
        $this->assertNotEquals($plainPassword, $user->password);
        $this->assertTrue($user->checkPassword($plainPassword));
    }

    /** @test */
    public function it_can_get_jwt_identifier()
    {
        // Given: existing user
        $user = User::factory()->create();

        // When: getting JWT identifier
        $jwtId = $user->getJWTIdentifier();

        // Then: check identifier
        $this->assertEquals($user->id, $jwtId);
    }

    /** @test */
    public function it_can_get_jwt_custom_claims()
    {
        // Given: existing user
        $user = User::factory()->create();

        // When: getting custom claims
        $claims = $user->getJWTCustomClaims();

        // Then: check claims
        $this->assertIsArray($claims);
        $this->assertEmpty($claims);
    }
}
