<?php

namespace Tests\Feature;

use App\Exceptions\PesananDitolakException;
use App\Exceptions\StokTidakCukupException;
use App\Models\Bahan;
use App\Models\Menu;
use App\Models\Resep;
use App\Models\User;
use App\Services\PesananService;
use App\Support\Biaya;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class PesananTest extends TestCase
{
    use RefreshDatabase;

    // Menyiapkan: Latte butuh susu 200 ml dan kopi 18 g. Susu hanya 0,3 liter (300 ml).
    private function siapkan(): array
    {
        $susu = Bahan::create(['nama_bahan' => 'Susu UHT', 'satuan' => 'liter', 'faktor_dasar' => 1000,
            'stok' => 0.3, 'batas_minimum' => 0, 'harga_satuan' => 20000]);
        $kopi = Bahan::create(['nama_bahan' => 'Biji Kopi', 'satuan' => 'kg', 'faktor_dasar' => 1000,
            'stok' => 1, 'batas_minimum' => 0, 'harga_satuan' => 200000]);

        $latte = Menu::create(['nama_menu' => 'Latte', 'harga_jual' => 25000, 'aktif' => true]);
        Resep::create(['id_menu' => $latte->id_menu, 'id_bahan' => $susu->id_bahan, 'takaran' => 200]);
        Resep::create(['id_menu' => $latte->id_menu, 'id_bahan' => $kopi->id_bahan, 'takaran' => 18]);
        $latte->perbaruiHppDanMargin();

        $kasir = User::create(['name' => 'Kasir Uji', 'nomor_hp' => '081200009991',
            'password' => 'kasir12345', 'peran' => 'Kasir', 'wajib_ganti' => false]);

        return [$susu, $kopi, $latte, $kasir];
    }

    private function data(Menu $menu, int $jumlah): array
    {
        return [
            'nomor_meja'        => 5,
            'metode_pembayaran' => 'Tunai',
            'item'              => [['id_menu' => $menu->id_menu, 'jumlah' => $jumlah]],
        ];
    }

    public function test_biaya_sesuai_contoh_soal(): void
    {
        $h = Biaya::hitung(100000);

        $this->assertEquals(5000.0, $h['service']);
        $this->assertEquals(10500.0, $h['pajak']);
        $this->assertEquals(115500.0, $h['total']);
    }

    public function test_pesanan_ditolak_bila_stok_kurang_dan_tidak_mengubah_data(): void
    {
        [$susu, , $latte, $kasir] = $this->siapkan();

        try {
            // 2 Latte butuh 400 ml susu, padahal hanya ada 300 ml
            app(PesananService::class)->buat($this->data($latte, 2), null, $kasir);
            $this->fail('Seharusnya ditolak karena stok kurang.');
        } catch (StokTidakCukupException $e) {
            $this->assertSame('Susu UHT', $e->kurang[0]['bahan']);
        }

        $this->assertDatabaseCount('pesanan', 0);
        $this->assertEquals(0.3, (float) $susu->fresh()->stok);
    }

    public function test_stok_berkurang_sesuai_resep(): void
    {
        [$susu, $kopi, $latte, $kasir] = $this->siapkan();

        app(PesananService::class)->buat($this->data($latte, 1), null, $kasir);

        $this->assertEquals(0.1, (float) $susu->fresh()->stok);     // 0,3 liter - 200 ml
        $this->assertEquals(0.982, (float) $kopi->fresh()->stok);   // 1 kg - 18 g
    }

    public function test_struk_lama_tidak_berubah_saat_harga_menu_naik(): void
    {
        [, , $latte, $kasir] = $this->siapkan();

        $pesanan = app(PesananService::class)->buat($this->data($latte, 1), null, $kasir);

        $latte->update(['harga_jual' => 30000]);   // harga naik setelah pesanan dibuat

        $p = $pesanan->fresh()->load('detail');
        $this->assertEquals(25000.0, (float) $p->subtotal);
        $this->assertEquals(28875.0, (float) $p->total_harga);      // 25.000 + 1.250 + 2.625
        $this->assertEquals(25000.0, (float) $p->detail[0]->harga_satuan);
    }

    public function test_pembatalan_mengembalikan_stok_dan_hanya_saat_baru(): void
    {
        [$susu, , $latte, $kasir] = $this->siapkan();
        $layanan = app(PesananService::class);

        $pesanan = $layanan->buat($this->data($latte, 1), null, $kasir);
        $layanan->batalkan($pesanan);

        $this->assertEquals(0.3, (float) $susu->fresh()->stok);
        $this->assertSame('Dibatalkan', $pesanan->fresh()->status);

        $this->expectException(PesananDitolakException::class);
        $layanan->batalkan($pesanan);   // sudah bukan Baru
    }
}
