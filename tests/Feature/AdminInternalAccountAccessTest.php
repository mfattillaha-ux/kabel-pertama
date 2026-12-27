<?php

namespace Tests\Feature;

use App\Models\User;
use Tests\TestCase;

class AdminInternalAccountAccessTest extends TestCase
{
    public function test_non_admin_cannot_access_internal_account_management(): void
    {
        $kasir = new User([
            'name' => 'Kasir',
            'email' => 'kasir@example.test',
            'level' => 'kasir',
        ]);

        $this->actingAs($kasir)
            ->get(route('akun-internal.index'))
            ->assertForbidden();
    }

    public function test_guest_is_redirected_to_login_from_internal_account_management(): void
    {
        $this->get(route('akun-internal.index'))
            ->assertRedirect(route('login'));
    }
}
