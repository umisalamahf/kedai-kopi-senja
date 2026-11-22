import { BASE_URL } from './config';
import { sesi, keluarkan, type Pengguna } from './auth';

// Kesalahan dari server atau jaringan, dengan pesan yang siap ditampilkan
export class GalatApi extends Error {
  status: number;
  constructor(status: number, pesan: string) {
    super(pesan);
    this.status = status;
  }
}

async function panggil<T>(metode: string, jalur: string, isi?: unknown): Promise<T> {
  const header: Record<string, string> = { Accept: 'application/json' };
  if (isi !== undefined) header['Content-Type'] = 'application/json';
  if (sesi.token) header['Authorization'] = 'Bearer ' + sesi.token;

  let respons: Response;
  try {
    respons = await fetch(BASE_URL + jalur, {
      method: metode,
      headers: header,
      body: isi !== undefined ? JSON.stringify(isi) : undefined,
    });
  } catch {
    throw new GalatApi(0, 'Tidak dapat terhubung ke server. Periksa Wi-Fi dan alamat server.');
  }

  let data: any = null;
  try {
    data = await respons.json();
  } catch {
    // jawaban tanpa isi
  }

  if (!respons.ok) {
    // Token tidak berlaku lagi: sesi dihapus, pengguna akan diarahkan ke layar login
    if (respons.status === 401 && sesi.token) keluarkan();

    // Utamakan pesan kesalahan pertama dari validasi, kalau ada
    const daftarGalat = data?.errors ? (Object.values(data.errors) as string[][]) : [];
    const pesan = daftarGalat[0]?.[0] ?? data?.message ?? 'Terjadi kesalahan (' + respons.status + ').';
    throw new GalatApi(respons.status, pesan);
  }

  return data as T;
}

export interface ResponsMasuk {
  token: string;
  wajib_ganti: boolean;
  pengguna: Pengguna;
}

export const api = {
  daftar: (nomorHp: string, password: string, nama: string) =>
    panggil<ResponsMasuk>('POST', '/daftar', { nomor_hp: nomorHp, password, nama: nama || null }),

  login: (nomorHp: string, password: string) =>
    panggil<ResponsMasuk>('POST', '/login', { nomor_hp: nomorHp, password }),

  gantiPassword: (passwordLama: string, passwordBaru: string) =>
    panggil<{ message: string }>('POST', '/ganti-password', {
      password_lama: passwordLama,
      password_baru: passwordBaru,
    }),

  logout: () => panggil<{ message: string }>('POST', '/logout'),
};