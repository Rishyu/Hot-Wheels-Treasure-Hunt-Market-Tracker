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

        $response = $this->post('/register', [
            'name' => 'Security Test User',
            'username' => 'securitytest',
            'email' => 'security@example.com',
            'password' => $plainPassword,
            'password_confirmation' => $plainPassword,
        ]);

        $user = User::where('email', 'security@example.com')->first();

        $this->assertNotNull($user);

        // Password must never be stored as plain text.
        $this->assertNotEquals(
            $plainPassword,
            $user->password
        );

        // The stored hash must correctly verify the password.
        $this->assertTrue(
            Hash::check($plainPassword, $user->password)
        );

        // Laravel bcrypt/argon hashes should be much longer than the original password.
        $this->assertGreaterThan(
            strlen($plainPassword),
            strlen($user->password)
        );
    }
}