<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\Concerns\MembuatData;
use Tests\TestCase;

class AutentikasiTest extends TestCase
{
    use MembuatData, RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->siapkanMaster();
    }

    public function test_tamu_diarahkan_ke_login(): void
    {
        $this->get('/dashboard')->assertRedirect('/login');
        $this->get('/super-admin/dashboard')->assertRedirect('/login');
    }

    public function test_tidak_ada_registrasi_publik(): void
    {
        $this->get('/register')->assertNotFound();
    }

    public function test_login_diarahkan_ke_dashboard_sesuai_role(): void
    {
        $peta = [
            $this->superAdmin()->email => '/super-admin/dashboard',
            $this->adminSekolah()->email => '/admin-sekolah/dashboard',
            $this->waliKelas()->email => '/wali-kelas/dashboard',
            $this->petugas()->email => '/petugas-dapur/dashboard',
        ];

        foreach ($peta as $email => $tujuan) {
            $this->post('/login', ['email' => $email, 'password' => 'password123'])->assertRedirect($tujuan);
            $this->get($tujuan)->assertOk();
            $this->post('/logout');
        }
    }

    public function test_password_salah_ditolak(): void
    {
        $user = $this->waliKelas();

        $this->from('/login')->post('/login', ['email' => $user->email, 'password' => 'salah'])
            ->assertRedirect('/login')->assertSessionHasErrors('email');
        $this->assertGuest();
    }

    public function test_akun_nonaktif_tidak_bisa_login(): void
    {
        $user = $this->waliKelas();
        $user->update(['aktif' => false]);

        $this->from('/login')->post('/login', ['email' => $user->email, 'password' => 'password123'])
            ->assertSessionHasErrors('email');
        $this->assertGuest();
    }

    public function test_akun_yang_dinonaktifkan_saat_login_langsung_keluar(): void
    {
        $user = $this->waliKelas();
        $this->actingAs($user)->get('/wali-kelas/dashboard')->assertOk();

        $user->update(['aktif' => false]);

        $this->get('/wali-kelas/dashboard')->assertRedirect('/login');
        $this->assertGuest();
    }

    public function test_role_tidak_boleh_masuk_area_role_lain(): void
    {
        $wali = $this->waliKelas();

        $this->actingAs($wali)->get('/super-admin/dashboard')->assertForbidden();
        $this->get('/super-admin/user')->assertForbidden();
        $this->get('/admin-sekolah/dashboard')->assertForbidden();
        $this->get('/petugas-dapur/dashboard')->assertForbidden();

        $this->actingAs($this->petugas())->get('/wali-kelas/laporan/buat')->assertForbidden();
        $this->actingAs($this->adminSekolah())->get('/super-admin/sppg')->assertForbidden();
    }

    public function test_ganti_password(): void
    {
        $user = $this->waliKelas();

        $this->actingAs($user)->put('/password', [
            'password_lama' => 'salah',
            'password' => 'baru12345',
            'password_confirmation' => 'baru12345',
        ])->assertSessionHasErrors('password_lama');

        $this->put('/password', [
            'password_lama' => 'password123',
            'password' => 'baru12345',
            'password_confirmation' => 'baru12345',
        ])->assertSessionHasNoErrors();

        $this->post('/logout');
        $this->post('/login', ['email' => $user->email, 'password' => 'baru12345'])->assertRedirect('/wali-kelas/dashboard');
    }
}
