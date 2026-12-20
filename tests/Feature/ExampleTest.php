<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ExampleTest extends TestCase
{
    use RefreshDatabase;

    private function user(string $role): User
    {
        return User::create(['name' => $role, 'email' => "$role@contoh.test", 'password' => 'password', 'role' => $role]);
    }

    public function test_tamu_diarahkan_ke_login(): void
    {
        $this->get('/dashboard')->assertRedirect('/login');
    }

    public function test_login_dengan_password_benar(): void
    {
        $user = $this->user('admin');
        $this->post('/login', ['email' => $user->email, 'password' => 'password'])->assertRedirect('/dashboard');
        $this->assertAuthenticatedAs($user);
    }

    public function test_pelapor_tidak_bisa_membuka_data_master(): void
    {
        $this->actingAs($this->user('pelapor'))->get('/sekolah')->assertForbidden();
    }

    public function test_admin_bisa_menambah_kategori(): void
    {
        $this->actingAs($this->user('admin'))->post('/kategori', ['nama' => 'Porsi'])->assertRedirect('/kategori');
        $this->assertDatabaseHas('kategori', ['nama' => 'Porsi']);
    }

    public function test_semua_halaman_admin_terbuka(): void
    {
        $this->actingAs($this->user('admin'));
        foreach (['dashboard', 'sekolah', 'dapur', 'kategori', 'menu'] as $halaman) {
            $this->get("/$halaman")->assertOk();
        }
        foreach (['sekolah', 'dapur', 'kategori', 'menu'] as $halaman) {
            $this->get("/$halaman/create")->assertOk();
        }
    }
}
