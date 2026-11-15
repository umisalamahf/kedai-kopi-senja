<?php

namespace App\Http\Controllers\Kasir;

use App\Exceptions\PesananDitolakException;
use App\Exceptions\StokTidakCukupException;
use App\Http\Controllers\Controller;
use App\Models\Menu;
use App\Models\Pesanan;
use App\Services\PesananService;
use Illuminate\Http\Request;

class PesananController extends Controller
{
    // W03: daftar pesanan dengan filter status, pencarian nomor, dan panel detail
    public function index(Request $request)
    {
        $status = $request->query('status');
        $cari   = trim((string) $request->query('q'));

        $daftar = Pesanan::query()
            ->when(in_array($status, ['Baru', 'Diproses', 'Selesai', 'Dibatalkan'], true),
                fn ($q) => $q->where('status', $status))
            ->when($cari !== '', function ($q) use ($cari) {
                $angka = preg_replace('/\D/', '', $cari);   // "KKS-105" -> "105"
                $angka !== '' ? $q->where('id_pesanan', (int) $angka) : $q->whereRaw('1 = 0');
            })
            ->latest('tanggal')->latest('id_pesanan')
            ->paginate(10)->withQueryString();

        // Pesanan yang detailnya ditampilkan di panel kanan
        $dipilih = $request->filled('lihat')
            ? Pesanan::with('detail.menu')->find($request->query('lihat'))
            : null;
        $dipilih ??= $daftar->first()?->load('detail.menu');

        return view('kasir.pesanan.index', compact('daftar', 'dipilih', 'status', 'cari'));
    }

    // W04: halaman buat pesanan
    public function create()
    {
        // Hanya nama, harga, kategori, foto, dan jumlah porsi. Resep, HPP, dan margin TIDAK dikirim (aturan soal).
        $menu = Menu::where('aktif', true)->orderBy('nama_menu')->get()
            ->map(fn (Menu $m) => [
                'id'       => $m->id_menu,
                'nama'     => $m->nama_menu,
                'harga'    => (float) $m->harga_jual,
                'kategori' => $m->kategori,
                'foto'     => $m->foto_url,
                'porsi'    => $m->porsiTersedia(),
            ])->values();

        return view('kasir.pesanan.create', compact('menu'));
    }

    public function store(Request $request, PesananService $layanan)
    {
        $data = $request->validate([
            'nomor_meja'        => ['required', 'integer', 'between:1,10'],
            'metode_pembayaran' => ['required', 'in:Tunai,QRIS'],
            'jumlah'            => ['required', 'array'],
            'jumlah.*'          => ['nullable', 'integer', 'min:0'],
        ]);

        $item = [];
        foreach ($data['jumlah'] as $idMenu => $jumlah) {
            if ((int) $jumlah > 0) {
                $item[] = ['id_menu' => (int) $idMenu, 'jumlah' => (int) $jumlah];
            }
        }

        if (! $item) {
            return back()->withInput()->with('galat', 'Pilih minimal satu menu.');
        }

        try {
            $pesanan = $layanan->buat([
                'nomor_meja'        => $data['nomor_meja'],
                'metode_pembayaran' => $data['metode_pembayaran'],
                'item'              => $item,
            ], null, $request->user());
        } catch (StokTidakCukupException $e) {
            return back()->withInput()->with('galat', $e->ringkas());
        } catch (PesananDitolakException $e) {
            return back()->withInput()->with('galat', $e->getMessage());
        }

        return redirect()->route('kasir.pesanan.show', $pesanan)->with('sukses', 'Pesanan dibuat.');
    }

    // W05: struk
    public function show(Pesanan $pesanan)
    {
        $pesanan->load('detail.menu');

        return view('kasir.pesanan.show', compact('pesanan'));
    }

    public function ubahStatus(Request $request, Pesanan $pesanan, PesananService $layanan)
    {
        $data = $request->validate(['status' => ['required', 'in:Diproses,Selesai']]);

        try {
            $layanan->ubahStatus($pesanan, $data['status']);
        } catch (PesananDitolakException $e) {
            return back()->with('galat', $e->getMessage());
        }

        return back()->with('sukses', 'Status diperbarui.');
    }

    public function batalkan(Pesanan $pesanan, PesananService $layanan)
    {
        try {
            $layanan->batalkan($pesanan);
        } catch (PesananDitolakException $e) {
            return back()->with('galat', $e->getMessage());
        }

        return back()->with('sukses', 'Pesanan dibatalkan dan stok dikembalikan.');
    }
}
