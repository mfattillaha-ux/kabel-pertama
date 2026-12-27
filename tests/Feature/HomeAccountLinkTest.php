<?php

namespace Tests\Feature;

use App\Models\User;
use Tests\TestCase;

class HomeAccountLinkTest extends TestCase
{
    public function test_authenticated_account_button_redirects_to_the_users_dashboard(): void
    {
        $admin = new User([
            'name' => 'Admin',
            'email' => 'admin@example.test',
            'level' => 'admin',
        ]);

        $homeResponse = $this->actingAs($admin)->get(route('beranda'));

        $homeResponse->assertOk()->assertSee('href="'.route('dashboard').'"', false);

        $this->get(route('dashboard'))
            ->assertRedirect(route('dashboard.admin'));
    }

    public function test_dashboard_redirects_users_to_their_role_dashboard(): void
    {
        $dashboardRoutes = [
            'admin' => 'dashboard.admin',
            'pelanggan' => 'dashboard.pelanggan',
            'kasir' => 'dashboard.kasir',
            'teknisi' => 'dashboard.teknisi',
            'pemilik_toko' => 'dashboard.pemilik',
        ];

        foreach ($dashboardRoutes as $level => $dashboardRoute) {
            $user = new User([
                'name' => 'Test User',
                'email' => $level.'@example.test',
                'level' => $level,
            ]);

            $this->actingAs($user)
                ->get(route('dashboard'))
                ->assertRedirect(route($dashboardRoute));
        }
    }

    public function test_dashboard_for_user_with_unknown_role_returns_forbidden(): void
    {
        $user = new User([
            'name' => 'Test User',
            'email' => 'unknown@example.test',
            'level' => 'unknown',
        ]);

        $this->actingAs($user)
            ->get(route('dashboard'))
            ->assertForbidden();
    }
}
