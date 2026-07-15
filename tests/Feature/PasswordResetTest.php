<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class PasswordResetTest extends TestCase
{
    use RefreshDatabase;

    public function test_user_can_reset_password_directly_with_email_and_new_password(): void
    {
        $user = User::create([
            'name' => 'Test User',
            'email' => 'user@example.com',
            'password' => Hash::make('old-password'),
            'role' => 'warga',
        ]);

        $response = $this->from(route('password.request'))
            ->post(route('password.email'), [
                'email' => 'user@example.com',
                'password' => 'new-password-123',
                'password_confirmation' => 'new-password-123',
            ]);

        $response->assertRedirect(route('login'));
        $response->assertSessionHas('status', 'Password berhasil direset.');
        $this->assertTrue(Hash::check('new-password-123', $user->fresh()->password));
    }
}
