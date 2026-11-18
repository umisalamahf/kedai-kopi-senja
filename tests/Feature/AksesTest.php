<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

// Hak akses diperiksa di server, termasuk bila halaman dibuka lewat alamat langsung (butir 9).
class AksesTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->withoutVite();   // tampilan tidak membutuhkan hasil build CSS/JS saat tes
    }

    private function pengguna(string $peran): User
    {
        return User::create([
            'name'        => $peran . ' Uji',
            'username'    => strtolower($peran) . 'uji',
            'nomor_hp'    => null,
            'password'    => 'rahasia12345',
            'peran'       => $peran,
            'wajib_ganti' => false,
        ]);
    }

    public function test_tamu_diarahkan_ke_login(): void
    {
        foreach (['/laporan', '/menu', '/kasir/pesanan'] as $alamat) {
            $this->get($alamat)->assertRedirect('/login');
        }
    }

    public function test_kasir_ditolak_di_semua_halaman_manajer(): void
    {
        $kasir = $this->pengguna('Kasir');

        foreach (['/bahan', '/stok', '/batas-minimum', '/menu', '/resep', '/margin', '/laporan'] as $alamat) {
            $this->actingAs($kasir)->get($alamat)->assertForbidden();
        }
    }

    public function test_manajer_ditolak_membuat_pesanan(): void
    {
        $manajer = $this->pengguna('Manajer');

        $this->actingAs($manajer)->get('/kasir/pesanan/baru')->assertForbidden();
        $this->actingAs($manajer)->post('/kasir/pesanan', [])->assertForbidden();
    }

    public function test_manajer_dapat_membuka_halaman_kelolanya(): void
    {
        $manajer = $this->pengguna('Manajer');

        foreach (['/bahan', '/stok', '/batas-minimum', '/menu', '/resep', '/margin', '/laporan'] as $alamat) {
            $this->actingAs($manajer)->get($alamat)->assertOk();
        }
    }

    public function test_kasir_dapat_membuka_halaman_pesanan(): void
    {
        $kasir = $this->pengguna('Kasir');

        $this->actingAs($kasir)->get('/kasir/pesanan')->assertOk();
        $this->actingAs($kasir)->get('/kasir/pesanan/baru')->assertOk();
    }
}
