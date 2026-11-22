import { createRouter, createWebHistory } from '@ionic/vue-router';
import type { RouteRecordRaw } from 'vue-router';
import { sesi } from '../auth';

const routes: Array<RouteRecordRaw> = [
  { path: '/', redirect: '/beranda' },
  { path: '/login', component: () => import('../views/LoginPage.vue'), meta: { tamu: true } },
  { path: '/daftar', component: () => import('../views/DaftarPage.vue'), meta: { tamu: true } },
  { path: '/ganti-password', component: () => import('../views/GantiPasswordPage.vue') },
  { path: '/beranda', component: () => import('../views/BerandaPage.vue') },
];

const router = createRouter({
  history: createWebHistory(import.meta.env.BASE_URL),
  routes,
});

// Penjaga halaman: mengatur siapa boleh membuka layar mana
router.beforeEach((to) => {
  const sudahLogin = !!sesi.token;
  const halamanTamu = Boolean(to.meta.tamu);

  // Sudah login tapi membuka layar login/daftar: arahkan ke dalam aplikasi
  if (halamanTamu && sudahLogin) return sesi.wajibGanti ? '/ganti-password' : '/beranda';

  // Belum login tapi membuka layar yang butuh login: arahkan ke login
  if (!halamanTamu && !sudahLogin) return '/login';

  // Password sementara belum diganti: hanya boleh di layar ganti password
  if (sudahLogin && sesi.wajibGanti && to.path !== '/ganti-password') return '/ganti-password';
});

export default router;