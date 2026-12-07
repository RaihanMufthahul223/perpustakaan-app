<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class DashboardTest extends TestCase
{
    use RefreshDatabase;

    public function test_guests_are_redirected_to_login(): void
    {
        $this->get('/dashboard')->assertRedirect(route('login'));
    }

    public function test_admin_can_see_dashboard(): void
    {
        $admin = User::factory()->admin()->create();

        $this->actingAs($admin)
            ->get('/dashboard')
            ->assertOk()
            ->assertSee('Dashboard Ringkasan')
            ->assertSee('Data Master Buku')
            ->assertSee('Sirkulasi Peminjaman Aktif');
    }

    public function test_kepala_sekolah_can_see_dashboard_without_admin_menus(): void
    {
        $kepalaSekolah = User::factory()->kepalaSekolah()->create();

        $this->actingAs($kepalaSekolah)
            ->get('/dashboard')
            ->assertOk()
            ->assertSee('Dashboard Ringkasan')
            ->assertSee('Kepala Sekolah')
            ->assertDontSee('Data Peminjam');
    }
}
