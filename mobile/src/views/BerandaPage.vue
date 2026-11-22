<template>
  <ion-page>
    <ion-header>
      <ion-toolbar>
        <ion-title>Kedai Kopi Senja</ion-title>
      </ion-toolbar>
    </ion-header>

    <ion-content class="ion-padding">
      <div class="kotak">
        <h2>Halo, {{ sesi.pengguna?.nama }}</h2>
        <p class="sub">Nomor HP: {{ sesi.pengguna?.nomor_hp }}</p>

        <p class="catatan">Menu dan pemesanan akan ditambahkan di tahap berikutnya.</p>

        <ion-button expand="block" fill="outline" router-link="/ganti-password">
          Ganti Password
        </ion-button>
        <ion-button expand="block" color="medium" class="jarak" @click="keluar">
          Keluar
        </ion-button>
      </div>
    </ion-content>
  </ion-page>
</template>

<script setup lang="ts">
import { IonPage, IonHeader, IonToolbar, IonTitle, IonContent, IonButton, useIonRouter } from '@ionic/vue';
import { api } from '../api';
import { sesi, keluarkan } from '../auth';

const ionRouter = useIonRouter();

async function keluar() {
  try {
    await api.logout();   // cabut token di server
  } catch {
    // tetap keluar di perangkat ini walau server tidak terjangkau
  }
  keluarkan();
  ionRouter.navigate('/login', 'root', 'replace');
}
</script>

<style scoped>
.kotak { max-width: 380px; margin: 0 auto; }
h2 { margin: 12px 0 0; font-size: 22px; font-weight: 700; }
.sub { margin: 4px 0 20px; color: #9a3412; }
.catatan { margin: 0 0 20px; font-size: 13px; color: #9a3412; }
.jarak { margin-top: 10px; }
</style>