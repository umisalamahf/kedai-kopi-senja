<?php

namespace App\Services;

use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;
use Throwable;

class SupplierClient
{
    /**
     * Mengambil data harga dari layanan Supplier.
     * Mengembalikan array bila berhasil, atau null bila gagal.
     * TIDAK PERNAH melempar error ke pemanggil: kegagalan Supplier tidak boleh
     * membuat sistem kafe berhenti.
     */
    public function ambilHarga(): ?array
    {
        $url = config('services.supplier.url');
        $key = config('services.supplier.key');

        if (! $url || ! $key) {
            Log::warning('Supplier: alamat atau API key belum diisi.');
            return null;
        }

        try {
            $respons = Http::withHeaders(['X-API-Key' => $key])   // [KONFIRMASI] nama header dari dokumentasi hari 1
                ->acceptJson()
                ->timeout(5)
                ->get($url);
        } catch (Throwable $e) {
            // Server mati, alamat salah, koneksi putus, waktu habis
            Log::warning('Supplier tidak dapat dihubungi: ' . $e->getMessage());
            return null;
        }

        if ($respons->failed()) {
            // Contoh: 401/403 (API key ditolak), 404, 500
            Log::warning('Supplier menjawab status ' . $respons->status());
            return null;
        }

        $data = $respons->json();

        return is_array($data) ? $data : null;
    }
}
