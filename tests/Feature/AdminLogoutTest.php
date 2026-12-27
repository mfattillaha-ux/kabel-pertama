<?php

namespace Tests\Feature;

use App\Models\User;
use Tests\TestCase;

class AdminLogoutTest extends TestCase
{
    public function test_every_user_role_can_logout_and_is_redirected_to_login(): void
    {
        foreach (['pelanggan', 'admin', 'teknisi', 'kasir', 'pemilik_toko'] as $level) {
            $user = new User([
                'name' => ucfirst($level),
                'email' => $level.'@example.test',
                'level' => $level,
            ]);

            $this->actingAs($user)
                ->withSession(['logout_test_marker' => true])
                ->post(route('logout'))
                ->assertRedirect(route('login'))
                ->assertSessionHas('success', 'Anda telah berhasil keluar dari SIMSERVIKOM.');

            $this->assertGuest();
            $this->assertFalse(session()->has('logout_test_marker'));
        }
    }

    public function test_each_role_has_a_working_logout_control_in_the_shared_layout(): void
    {
        foreach (['pelanggan', 'admin', 'teknisi', 'kasir', 'pemilik_toko'] as $level) {
            $user = new User([
                'name' => ucfirst($level),
                'email' => $level.'@example.test',
                'level' => $level,
            ]);

            $this->actingAs($user)
                ->view('layouts.app')
                ->assertSee('id="userMenuTrigger"', false)
                ->assertSee('action="'.route('logout').'"', false)
                ->assertSee('Logout');
        }
    }

    public function test_login_page_keeps_registration_available_after_logout(): void
    {
        $user = new User([
            'name' => 'Pelanggan',
            'email' => 'pelanggan@example.test',
            'level' => 'pelanggan',
        ]);

        $this->actingAs($user)
            ->post(route('logout'))
            ->assertRedirect(route('login'));

        $this->get(route('login'))
            ->assertOk()
            ->assertSee(route('register'), false)
            ->assertSee('Registrasi Akun Pelanggan');
    }
}
