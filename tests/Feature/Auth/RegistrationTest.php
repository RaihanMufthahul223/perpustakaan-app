<?php

namespace Tests\Feature\Auth;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class RegistrationTest extends TestCase
{
    use RefreshDatabase;

    public function test_registration_screen_can_be_rendered(): void
    {
        $this->get('/register')
            ->assertOk()
            ->assertSee('Buat Akun Pengelola');
    }

    public function test_new_user_can_register(): void
    {
        $response = $this->post('/register', [
            'nama_lengkap' => 'Ahmad Fauzi',
            'username' => 'ahmad.fauzi',
            'role' => 'admin',
            'password' => 'password123',
            'password_confirmation' => 'password123',
        ]);

        $response->assertRedirect(route('dashboard'));

        $user = User::where('username', 'ahmad.fauzi')->firstOrFail();

        $this->assertSame('Ahmad Fauzi', $user->nama_lengkap);
        $this->assertSame('admin', $user->role);
        $this->assertTrue(Hash::check('password123', $user->password));
        $this->assertAuthenticatedAs($user);
    }

    public function test_username_must_be_unique(): void
    {
        User::factory()->create(['username' => 'admin']);

        $response = $this->from('/register')->post('/register', [
            'nama_lengkap' => 'Ahmad Fauzi',
            'username' => 'admin',
            'role' => 'admin',
            'password' => 'password123',
            'password_confirmation' => 'password123',
        ]);

        $response->assertRedirect('/register');
        $response->assertSessionHasErrors('username');
        $this->assertGuest();
    }

    public function test_password_must_meet_minimum_requirements(): void
    {
        $response = $this->from('/register')->post('/register', [
            'nama_lengkap' => 'Ahmad Fauzi',
            'username' => 'ahmad.fauzi',
            'role' => 'admin',
            'password' => 'short',
            'password_confirmation' => 'short',
        ]);

        $response->assertSessionHasErrors('password');
        $this->assertGuest();
    }

    public function test_role_must_be_valid(): void
    {
        $response = $this->from('/register')->post('/register', [
            'nama_lengkap' => 'Ahmad Fauzi',
            'username' => 'ahmad.fauzi',
            'role' => 'superadmin',
            'password' => 'password123',
            'password_confirmation' => 'password123',
        ]);

        $response->assertSessionHasErrors('role');
        $this->assertGuest();
    }
}
