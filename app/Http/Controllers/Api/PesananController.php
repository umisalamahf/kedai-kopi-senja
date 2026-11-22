<?php

namespace App\Http\Controllers\Api;

use App\Exceptions\PesananDitolakException;
use App\Exceptions\StokTidakCukupException;
use App\Http\Controllers\Controller;
use App\Models\Menu;
use App\Models\Pesanan;
use App\Services\PesananService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class PesananController extends Controller
{
    // Daftar menu aktif untuk dipesan. Resep, HPP, dan margin tidak dikirim.
    public function menu(): JsonResponse
    {
        $menu = Menu::where('aktif', true)->orderBy('kategori')->orderBy('nama_menu')->get()
            ->map(fn (Menu $m) => [
                'id_menu'    => $m->id_menu,
                'nama_menu'  => $m->nama_menu,
                'kategori'   => $m->kategori,
                'harga_jual' => (float) $m->harga_jual,
                'tersedia'   => $m->porsiTersedia() >= 1,   // false = Habis atau belum ada resep
            ]);

        return response()->json(['menu' => $menu]);
    }

    // Membuat pesanan. Aturan stok dan "satu pesanan Baru" dijaga oleh PesananService.
    public function store(Request $request, PesananService $layanan): JsonResponse
    {
        $data = $request->validate([
            'nomor_meja'        => ['required', 'integer', 'between:1,10'],
            'metode_pembayaran' => ['required', 'in:Tunai,QRIS'],
            'item'              => ['required', 'array', 'min:1'],
            'item.*.id_menu'    => ['required', 'integer'],
            'item.*.jumlah'     => ['required', 'integer', 'min:1', 'max:99'],
        ]);

        try {
            $pesanan = $layanan->buat($data, $request->user(), null);
        } catch (StokTidakCukupException $e) {
            return response()->json(['message' => $e->ringkas(), 'kurang' => $e->kurang], 422);
        } catch (PesananDitolakException $e) {
            return response()->json(['message' => $e->getMessage()], $e->status);
        }

        return response()->json(['pesanan' => $this->struk($pesanan)], 201);
    }

    // Daftar pesanan milik pelanggan yang sedang login (terbaru dulu)
    public function index(Request $request): JsonResponse
    {
        $daftar = Pesanan::where('id_pelanggan', $request->user()->id)
            ->latest('tanggal')->latest('id_pesanan')->get()
            ->map(fn (Pesanan $p) => [
                'id_pesanan'  => $p->id_pesanan,
                'nomor'       => $p->nomor,
                'status'      => $p->status,
                'nomor_meja'  => $p->nomor_meja,
                'total_harga' => (float) $p->total_harga,
                'tanggal'     => $p->tanggal->toIso8601String(),
            ]);

        return response()->json(['pesanan' => $daftar]);
    }

    // Status dan struk satu pesanan. Pesanan orang lain tidak bisa dibuka (404).
    public function show(Request $request, int $id): JsonResponse
    {
        $pesanan = Pesanan::where('id_pelanggan', $request->user()->id)
            ->where('id_pesanan', $id)->firstOrFail();

        return response()->json(['pesanan' => $this->struk($pesanan)]);
    }

    // Bentuk struk: rincian item, subtotal, service, pajak, total (angka disalin saat pesanan dibuat)
    private function struk(Pesanan $p): array
    {
        $p->load('detail.menu');

        return [
            'id_pesanan'        => $p->id_pesanan,
            'nomor'             => $p->nomor,
            'status'            => $p->status,
            'nomor_meja'        => $p->nomor_meja,
            'metode_pembayaran' => $p->metode_pembayaran,
            'tanggal'           => $p->tanggal->toIso8601String(),
            'item'              => $p->detail->map(fn ($d) => [
                'nama_menu'    => $d->menu->nama_menu,
                'jumlah'       => $d->jumlah,
                'harga_satuan' => (float) $d->harga_satuan,
                'subtotal'     => (float) $d->subtotal,
            ])->values(),
            'subtotal'          => (float) $p->subtotal,
            'service_charge'    => (float) $p->service_charge,
            'pajak'             => (float) $p->pajak,
            'total_harga'       => (float) $p->total_harga,
        ];
    }
}