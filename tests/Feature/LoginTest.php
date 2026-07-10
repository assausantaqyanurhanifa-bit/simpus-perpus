<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class LoginTest extends TestCase
{
    use RefreshDatabase;

    /** @test */
    public function user_dapat_login_dengan_kredensial_valid()
    {
        $user = User::factory()->create([
            'email' => 'admin@simpus.test',
            'password' => bcrypt('password123'),
        ]);

        $response = $this->post('/login', [
            'email' => 'admin@simpus.test',
            'password' => 'password123',
        ]);

        $this->assertAuthenticatedAs($user);
        $response->assertRedirect(route('dashboard'));
    }

    /** @test */
    public function login_gagal_dengan_password_salah_dan_menampilkan_pesan_error()
    {
        User::factory()->create([
            'email' => 'admin@simpus.test',
            'password' => bcrypt('password123'),
        ]);

        $response = $this->post('/login', [
            'email' => 'admin@simpus.test',
            'password' => 'password-salah',
        ]);

        $this->assertGuest();
        $response->assertSessionHasErrors(['email']);
    }

    /** @test */
    public function halaman_dashboard_tidak_bisa_diakses_tanpa_login()
    {
        $response = $this->get('/');
        $response->assertRedirect(route('login'));
    }
}
