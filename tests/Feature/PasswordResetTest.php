<?php

namespace Tests\Feature;

use Illuminate\Support\Facades\Password;
use Tests\TestCase;

class PasswordResetTest extends TestCase
{
    public function test_reset_link_request_is_available_from_login(): void
    {
        $this->get(route('login'))
            ->assertOk()
            ->assertSee(route('password.request'));

        $this->get(route('password.request'))
            ->assertOk()
            ->assertSee('Kirim tautan pemulihan');
    }

    public function test_reset_link_response_does_not_disclose_whether_email_exists(): void
    {
        $message = 'Jika alamat email terdaftar, tautan pemulihan kata sandi akan dikirim.';

        Password::shouldReceive('sendResetLink')
            ->once()
            ->with(['email' => 'unknown@example.test'])
            ->andReturn(Password::INVALID_USER);

        $this->from(route('password.request'))
            ->post(route('password.email'), ['email' => 'unknown@example.test'])
            ->assertRedirect(route('password.request'))
            ->assertSessionHas('status', $message);
    }

    public function test_valid_reset_token_result_redirects_to_login(): void
    {
        Password::shouldReceive('reset')
            ->once()
            ->with(
                [
                    'token' => 'valid-token',
                    'email' => 'user@example.test',
                    'password' => 'new-password',
                ],
                \Mockery::type(\Closure::class)
            )
            ->andReturn(Password::PASSWORD_RESET);

        $this->post(route('password.update'), [
            'token' => 'valid-token',
            'email' => 'user@example.test',
            'password' => 'new-password',
            'password_confirmation' => 'new-password',
        ])
            ->assertRedirect(route('login'))
            ->assertSessionHas('success', 'Kata sandi berhasil diubah. Silakan login.');
    }
}
