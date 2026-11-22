<template>
  <ion-page>
    <ion-header>
      <ion-toolbar>
        <ion-buttons v-if="!sesi.wajibGanti" slot="start">
          <ion-back-button default-href="/beranda" text="Kembali" />
        </ion-buttons>
        <ion-title>Ganti Password</ion-title>
      </ion-toolbar>
    </ion-header>

    <ion-content class="ion-padding">
      <form class="kotak" @submit.prevent="kirim">
        <p v-if="sesi.wajibGanti" class="info">
          Anda masuk dengan password sementara dari Kasir. Ganti password terlebih dahulu
          sebelum memakai aplikasi.
        </p>

        <ion-input
          v-model="passwordLama"
          label="Password lama"
          label-placement="floating"
          fill="outline"
          type="password"
        >
          <ion-input-password-toggle slot="end" />
        </ion-input>
        <ion-input
          v-model="passwordBaru"
          class="jarak"
          label="Password baru (minimal 8 karakter)"
          label-placement="floating"
          fill="outline"
          type="password"
        />
        <ion-input
          v-model="ulangi"
          class="jarak"
          label="Ulangi password baru"
          label-placement="floating"
          fill="outline"
          type="password"
        />

        <p v-if="galat" class="galat">{{ galat }}</p>

        <ion-button type="submit" expand="block" class="jarak" :disabled="sibuk">
          {{ sibuk ? 'Memproses...' : 'Simpan Password' }}
        </ion-button>

        <ion-button v-if="sesi.wajibGanti" fill="clear" color="medium" expand="block" @click="keluar">
          Keluar
        </ion-button>
      </form>
    </ion-content>
  </ion-page>
</template>

<script setup lang="ts">
import { ref } from 'vue';
import {
  IonPage, IonHeader, IonToolbar, IonTitle, IonButtons, IonBackButton, IonContent,
  IonInput, IonInputPasswordToggle, IonButton, useIonRouter, toastController,
} from '@ionic/vue';
import { api } from '../api';
import { sesi, tandaiSudahGanti, keluarkan } from '../auth';

const ionRouter = useIonRouter();

const passwordLama = ref('');
const passwordBaru = ref('');
const ulangi = ref('');
const galat = ref('');
const sibuk = ref(false);

async function kirim() {
  galat.value = '';

  if (!passwordLama.value) {
    galat.value = 'Isi password lama.';
    return;
  }
  if (passwordBaru.value.length < 8) {
    galat.value = 'Password baru minimal 8 karakter.';
    return;
  }
  if (passwordBaru.value === passwordLama.value) {
    galat.value = 'Password baru harus berbeda dari password lama.';
    return;
  }
  if (passwordBaru.value !== ulangi.value) {
    galat.value = 'Ulangi password baru tidak sama.';
    return;
  }

  sibuk.value = true;
  try {
    await api.gantiPassword(passwordLama.value, passwordBaru.value);
    tandaiSudahGanti();

    const pesan = await toastController.create({
      message: 'Password berhasil diganti.',
      duration: 2000,
      color: 'success',
    });
    await pesan.present();

    ionRouter.navigate('/beranda', 'root', 'replace');
  } catch (e) {
    galat.value = e instanceof Error ? e.message : 'Terjadi kesalahan.';
  } finally {
    sibuk.value = false;
  }
}

async function keluar() {
  try {
    await api.logout();
  } catch {
    // tetap keluar di perangkat ini walau server tidak terjangkau
  }
  keluarkan();
  ionRouter.navigate('/login', 'root', 'replace');
}
</script>

<style scoped>
.kotak { max-width: 380px; margin: 0 auto; }
.jarak { margin-top: 14px; }
.info {
  margin: 0 0 18px; padding: 10px 12px; border-radius: 10px; font-size: 14px;
  background: #ffedd5; color: #7c2d12; border: 1px solid #fdba74;
}
.galat {
  margin: 14px 0 0; padding: 10px 12px; border-radius: 10px;
  background: #fef2f2; color: #991b1b; border: 1px solid #fca5a5; font-size: 14px;
}
</style>