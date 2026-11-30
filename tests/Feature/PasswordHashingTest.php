<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class PasswordHashingTest extends TestCase
{
    use RefreshDatabase;

    public function test_registered_user_password_is_hashed_in_database(): void
    {
        $plainPassword = 'SecurePassword123!';

        $this->post('/register', [
            'name' => 'Security Test User',
            'username' => 'securitytest',
            'email' => 'security@example.com',
            'password' => $plainPassword,
            'password_confirmation' => $plainPassword,
        ]);

        $user = User::where('email', 'security@example.com')->first();

        $this->assertNotNull($user);

        $this->assertNotEquals(
            $plainPassword,
            $user->password
        );

        $this->assertTrue(
            Hash::check($plainPassword, $user->password)
        );
    }
}