import { reactive } from 'vue';

// Data sesi login disimpan di localStorage supaya tetap ada saat aplikasi ditutup.
const KUNCI = 'kedai_sesi';

export interface Pengguna {
  id: number;
  nama: string;
  nomor_hp: string;
}

interface Sesi {
  token: string | null;
  wajibGanti: boolean;   // true: pelanggan harus mengganti password sementara
  pengguna: Pengguna | null;
}

function baca(): Sesi {
  try {
    const mentah = localStorage.getItem(KUNCI);
    if (mentah) return JSON.parse(mentah) as Sesi;
  } catch {
    // data rusak: anggap belum login
  }
  return { token: null, wajibGanti: false, pengguna: null };
}

// reactive: tampilan ikut berubah saat isinya berubah
export const sesi = reactive<Sesi>(baca());

function simpan() {
  localStorage.setItem(KUNCI, JSON.stringify(sesi));
}

export function masukkan(token: string, wajibGanti: boolean, pengguna: Pengguna) {
  sesi.token = token;
  sesi.wajibGanti = wajibGanti;
  sesi.pengguna = pengguna;
  simpan();
}

export function tandaiSudahGanti() {
  sesi.wajibGanti = false;
  simpan();
}

export function keluarkan() {
  sesi.token = null;
  sesi.wajibGanti = false;
  sesi.pengguna = null;
  localStorage.removeItem(KUNCI);
}