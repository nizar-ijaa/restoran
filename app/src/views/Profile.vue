<template>
  <ion-page>
    <ion-header class="ion-no-border">
      <ion-toolbar>
        <ion-title>Profile</ion-title>
      </ion-toolbar>
    </ion-header>

    <ion-content class="ion-padding">
      <div class="profile-header">
        <ion-avatar class="profile-avatar">
          <img src="https://ionicframework.com/docs/img/demos/avatar.svg" />
        </ion-avatar>
        <h2>John Doe</h2>
        <p>john.doe@example.com</p>
      </div>

      <ion-list lines="full" class="profile-list">
        <ion-item button :detail="true">
          <ion-icon :icon="personOutline" slot="start" color="primary"></ion-icon>
          <ion-label>Account Details</ion-label>
        </ion-item>
        <ion-item button :detail="true">
          <ion-icon :icon="locationOutline" slot="start" color="primary"></ion-icon>
          <ion-label>Delivery Addresses</ion-label>
        </ion-item>
        <ion-item button :detail="true">
          <ion-icon :icon="timeOutline" slot="start" color="primary"></ion-icon>
          <ion-label>Order History</ion-label>
        </ion-item>
        <ion-item button :detail="true">
          <ion-icon :icon="notificationsOutline" slot="start" color="primary"></ion-icon>
          <ion-label>Notifications</ion-label>
        </ion-item>
        <ion-item button :detail="true">
          <ion-icon :icon="helpCircleOutline" slot="start" color="primary"></ion-icon>
          <ion-label>Help & Support</ion-label>
        </ion-item>
      </ion-list>

      <div class="logout-section">
        <ion-button expand="block" shape="round" color="light" class="logout-btn" @click="logout">
          <ion-icon :icon="logOutOutline" slot="start" color="danger"></ion-icon>
          <span style="color: var(--ion-color-danger)">Log Out</span>
        </ion-button>
      </div>
    </ion-content>
  </ion-page>
</template>

<script setup lang="ts">
import { useRouter } from 'vue-router';
import { 
  IonPage, IonHeader, IonToolbar, IonTitle, IonContent, IonAvatar,
  IonList, IonItem, IonLabel, IonIcon, IonButton
} from '@ionic/vue';
import { 
  personOutline, locationOutline, timeOutline, notificationsOutline, 
  helpCircleOutline, logOutOutline 
} from 'ionicons/icons';

const router = useRouter();

const logout = () => {
  // Simple logout bypass
  router.push('/login');
};
</script>

<style scoped>
.profile-header {
  display: flex;
  flex-direction: column;
  align-items: center;
  padding: 32px 0;
  margin-bottom: 24px;
}

.profile-avatar {
  width: 100px;
  height: 100px;
  margin-bottom: 16px;
  border: 4px solid var(--ion-color-light-tint);
  box-shadow: 0 4px 12px rgba(0,0,0,0.1);
}

.profile-header h2 {
  font-size: 24px;
  font-weight: bold;
  margin: 0 0 4px 0;
}

.profile-header p {
  color: var(--ion-color-medium);
  margin: 0;
}

.profile-list {
  background: transparent;
  border-radius: 16px;
  overflow: hidden;
  margin-bottom: 32px;
}

.profile-list ion-item {
  --background: var(--ion-color-light-tint);
  --padding-start: 16px;
}

.logout-section {
  padding: 0 16px 32px 16px;
}

.logout-btn {
  --background: var(--ion-color-light-tint);
}
</style>
