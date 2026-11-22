<template>
  <ion-page>
    <ion-header>
      <ion-toolbar>
        <ion-buttons slot="start">
          <ion-back-button default-href="/login" text="Kembali" />
        </ion-buttons>
        <ion-title>Daftar</ion-title>
      </ion-toolbar>
    </ion-header>

    <ion-content class="ion-padding">
      <form class="kotak" @submit.prevent="kirim">
        <p class="sub">Buat akun dengan nomor HP Anda.</p>

        <ion-input
          v-model="nama"
          label="Nama (boleh kosong)"
          label-placement="floating"
          fill="outline"
          autocomplete="name"
        />
        <ion-input
          v-model="nomorHp"
          class="jarak"
          label="Nomor HP"
          label-placement="floating"
          fill="outline"
          type="tel"
          inputmode="numeric"
          helper-text="Diawali 08, 10 sampai 13 digit"
        />
        <ion-input
          v-model="password"
          class="jarak"
          label="Password (minimal 8 karakter)"
          label-placement="floating"
          fill="outline"
          type="password"
        >
          <ion-input-password-toggle slot="end" />
        </ion-input>
        <ion-input
          v-model="ulangi"
          class="jarak"
          label="Ulangi password"
          label-placement="floating"
          fill="outline"
          type="password"
        />

        <p v-if="galat" class="galat">{{ galat }}</p>

        <ion-button type="submit" expand="block" class="jarak" :disabled="sibuk">
          {{ sibuk ? 'Memproses...' : 'Daftar' }}
        </ion-button>
      </form>
    </ion-content>
  </ion-page>
</template>

<script setup lang="ts">
import { ref } from 'vue';
import {
  IonPage, IonHeader, IonToolbar, IonTitle, IonButtons, IonBackButton, IonContent,
  IonInput, IonInputPasswordToggle, IonButton, useIonRouter,
} from '@ionic/vue';
import { api } from '../api';
import { masukkan } from '../auth';

const ionRouter = useIonRouter();

const nama = ref('');
const nomorHp = ref('');
const password = ref('');
const ulangi = ref('');
const galat = ref('');
const sibuk = ref(false);

async function kirim() {
  galat.value = '';

  // Pemeriksaan awal di aplikasi (server tetap memeriksa ulang)
  const nomor = nomorHp.value.replace(/[\s-]/g, '');
  if (!/^08[0-9]{8,11}$/.test(nomor)) {
    galat.value = 'Nomor HP hanya boleh berisi angka, diawali 08, dan terdiri dari 10 sampai 13 digit.';
    return;
  }
  if (password.value.length < 8) {
    galat.value = 'Password minimal 8 karakter.';
    return;
  }
  if (password.value !== ulangi.value) {
    galat.value = 'Ulangi password tidak sama.';
    return;
  }

  sibuk.value = true;
  try {
    const hasil = await api.daftar(nomor, password.value, nama.value.trim());
    masukkan(hasil.token, hasil.wajib_ganti, hasil.pengguna);
    ionRouter.navigate('/beranda', 'root', 'replace');
  } catch (e) {
    galat.value = e instanceof Error ? e.message : 'Terjadi kesalahan.';
  } finally {
    sibuk.value = false;
  }
}
</script>

<style scoped>
.kotak { max-width: 380px; margin: 0 auto; }
.sub { margin: 4px 0 20px; color: #9a3412; }
.jarak { margin-top: 14px; }
.galat {
  margin: 14px 0 0; padding: 10px 12px; border-radius: 10px;
  background: #fef2f2; color: #991b1b; border: 1px solid #fca5a5; font-size: 14px;
}
</style>