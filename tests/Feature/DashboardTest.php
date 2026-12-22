<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class DashboardTest extends TestCase
{
    use RefreshDatabase;

    public function test_authenticated_users_can_view_role_specific_dashboard_shortcuts(): void
    {
        foreach ([
            'admin' => 'Pesanan Masuk',
            'petugas' => 'Antrean Pengantaran',
            'mahasiswa' => 'Katalog Menu',
        ] as $role => $shortcut) {
            $user = User::factory()->create(['role' => $role]);

            $response = $this->actingAs($user)->get(route('dashboard'));

            $response->assertOk()
                ->assertViewIs('dashboard')
                ->assertSee('Akses cepat')
                ->assertSee($shortcut)
                ->assertSee($user->name);
        }
    }
}
