<?php

namespace App\Services;

use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;
use Throwable;

class SupplierClient
{
    /**
     * Mengambil harga bahan dari layanan Supplier (GET {url}/harga-bahan).
     * Mengembalikan array ['diperbarui' => ..., 'data' => [...]] bila berhasil, atau null bila gagal.
     * TIDAK PERNAH melempar error ke pemanggil: kegagalan Supplier tidak boleh
     * membuat sistem kafe berhenti.
     */
    public function ambilHarga(): ?array
    {
        $url = rtrim((string) config('services.supplier.url'), '/');
        $key = (string) config('services.supplier.key');

        if ($url === '' || $key === '') {
            Log::warning('Supplier: alamat atau API key belum diisi.');
            return null;
        }

        try {
            $respons = Http::withHeaders(['X-API-Key' => $key])
                ->acceptJson()
                ->connectTimeout(4)
                ->timeout(8)
                ->get($url . '/harga-bahan');
        } catch (Throwable $e) {
            // Alamat salah, server mati, koneksi putus, waktu habis, masalah sertifikat
            Log::warning('Supplier tidak dapat dihubungi: ' . $e->getMessage());
            return null;
        }

        if ($respons->failed()) {
            // Contoh: 401 (API key ditolak), 404, 500
            Log::warning('Supplier menjawab status ' . $respons->status());
            return null;
        }

        $json = $respons->json();

        if (! is_array($json) || ! isset($json['data']) || ! is_array($json['data'])) {
            Log::warning('Supplier: format respons tidak dikenali.');
            return null;
        }

        return $json;
    }
}