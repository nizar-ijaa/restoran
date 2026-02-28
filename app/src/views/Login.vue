<template>
  <ion-page>
    <ion-content class="ion-padding" :scroll-y="false">
      <div class="login-container">
        <div class="logo-section">
          <ion-icon :icon="restaurant" class="main-logo" color="primary"></ion-icon>
          <h1>RestoMobile</h1>
          <p>Delicious food, delivered to you</p>
        </div>

        <div class="form-section">
          <ion-item class="custom-input" lines="none">
            <ion-icon :icon="mailOutline" slot="start" color="medium"></ion-icon>
            <ion-input type="email" placeholder="Email address" v-model="email"></ion-input>
          </ion-item>
          
          <ion-item class="custom-input" lines="none">
            <ion-icon :icon="lockClosedOutline" slot="start" color="medium"></ion-icon>
            <ion-input type="password" placeholder="Password" v-model="password"></ion-input>
          </ion-item>

          <ion-button expand="block" class="login-btn" @click="handleLogin" shape="round">
            Log In
          </ion-button>
        </div>
      </div>
    </ion-content>
  </ion-page>
</template>

<script setup lang="ts">
import { ref } from 'vue';
import { useRouter } from 'vue-router';
import { 
  IonPage, IonContent, IonInput, IonItem, IonButton, IonIcon 
} from '@ionic/vue';
import { mailOutline, lockClosedOutline, restaurant } from 'ionicons/icons';

const router = useRouter();
const email = ref('');
const password = ref('');

const handleLogin = () => {
  // Simple auth logic bypass
  if (email.value || !email.value) { // Allows passing for now
    router.push('/tabs/home');
  }
};
</script>

<style scoped>
.login-container {
  display: flex;
  flex-direction: column;
  justify-content: center;
  height: 100%;
  padding: 20px;
}

.logo-section {
  text-align: center;
  margin-bottom: 50px;
}

.main-logo {
  font-size: 80px;
  margin-bottom: 20px;
}

.logo-section h1 {
  font-size: 28px;
  font-weight: bold;
  margin: 0 0 10px 0;
  color: var(--ion-color-dark);
}

.logo-section p {
  color: var(--ion-color-medium);
  margin: 0;
}

.form-section {
  display: flex;
  flex-direction: column;
  gap: 15px;
}

.custom-input {
  --background: #f4f5f8;
  --border-radius: 12px;
  --padding-start: 15px;
  margin-bottom: 10px;
  border-radius: 12px;
}

.login-btn {
  margin-top: 20px;
  height: 50px;
  --box-shadow: 0 4px 12px rgba(var(--ion-color-primary-rgb), 0.3);
}
</style>
