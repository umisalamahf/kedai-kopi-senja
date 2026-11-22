<template>
  <ion-page>
    <ion-content class="ion-padding">
      <form class="kotak" @submit.prevent="masuk">
        <div class="logo">
          <ion-icon :icon="cafeOutline" />
        </div>
        <h1>Kedai Kopi Senja</h1>
        <p class="sub">Masuk untuk memesan</p>

        <ion-input
          v-model="nomorHp"
          label="Nomor HP"
          label-placement="floating"
          fill="outline"
          type="tel"
          inputmode="numeric"
          autocomplete="tel"
        />
        <ion-input
          v-model="password"
          class="jarak"
          label="Password"
          label-placement="floating"
          fill="outline"
          type="password"
        >
          <ion-input-password-toggle slot="end" />
        </ion-input>

        <p v-if="galat" class="galat">{{ galat }}</p>

        <ion-button type="submit" expand="block" class="jarak" :disabled="sibuk">
          {{ sibuk ? 'Memproses...' : 'Masuk' }}
        </ion-button>
        <ion-button fill="clear" expand="block" router-link="/daftar">
          Belum punya akun? Daftar
        </ion-button>

        <p class="catatan">Lupa password? Minta Kasir mereset password Anda.</p>
      </form>
    </ion-content>
  </ion-page>
</template>

<script setup lang="ts">
import { ref } from 'vue';
import {
  IonPage, IonContent, IonInput, IonInputPasswordToggle, IonButton, IonIcon, useIonRouter,
} from '@ionic/vue';
import { cafeOutline } from 'ionicons/icons';
import { api } from '../api';
import { masukkan } from '../auth';

const ionRouter = useIonRouter();

const nomorHp = ref('');
const password = ref('');
const galat = ref('');
const sibuk = ref(false);

async function masuk() {
  galat.value = '';
  if (!nomorHp.value.trim() || !password.value) {
    galat.value = 'Isi nomor HP dan password.';
    return;
  }

  sibuk.value = true;
  try {
    const hasil = await api.login(nomorHp.value, password.value);
    masukkan(hasil.token, hasil.wajib_ganti, hasil.pengguna);
    // Password sementara (hasil reset Kasir) wajib diganti dulu
    ionRouter.navigate(hasil.wajib_ganti ? '/ganti-password' : '/beranda', 'root', 'replace');
  } catch (e) {
    galat.value = e instanceof Error ? e.message : 'Terjadi kesalahan.';
  } finally {
    sibuk.value = false;
  }
}
</script>

<style scoped>
.kotak { max-width: 380px; margin: 0 auto; padding-top: 8vh; text-align: center; }
.logo {
  width: 64px; height: 64px; margin: 0 auto 12px; border-radius: 18px;
  background: var(--ion-color-primary); color: #fff;
  display: flex; align-items: center; justify-content: center; font-size: 34px;
}
h1 { margin: 8px 0 0; font-size: 24px; font-weight: 700; }
.sub { margin: 4px 0 24px; color: #9a3412; }
.jarak { margin-top: 14px; }
.galat {
  margin: 14px 0 0; padding: 10px 12px; border-radius: 10px; text-align: left;
  background: #fef2f2; color: #991b1b; border: 1px solid #fca5a5; font-size: 14px;
}
.catatan { margin-top: 18px; font-size: 13px; color: #9a3412; }
</style>