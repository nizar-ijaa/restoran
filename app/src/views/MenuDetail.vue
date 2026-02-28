<template>
  <ion-page>
    <ion-header class="ion-no-border">
      <ion-toolbar>
        <ion-buttons slot="start">
          <ion-back-button default-href="/tabs/menu"></ion-back-button>
        </ion-buttons>
        <ion-title>Details</ion-title>
      </ion-toolbar>
    </ion-header>

    <ion-content class="ion-padding" v-if="menu">
      <div class="image-container">
        <img :src="menu.image" :alt="menu.name" />
      </div>

      <div class="info-section">
        <div class="title-row">
          <h1>{{ menu.name }}</h1>
          <h2 class="price">Rp {{ menu.price.toLocaleString('id-ID') }}</h2>
        </div>
        
        <p class="description">{{ menu.description }}</p>

        <div class="quantity-selector">
          <h3>Quantity</h3>
          <div class="stepper">
            <ion-button fill="clear" color="medium" @click="decreaseQty">
              <ion-icon :icon="remove" slot="icon-only"></ion-icon>
            </ion-button>
            <span class="qty-value">{{ quantity }}</span>
            <ion-button fill="clear" color="primary" @click="increaseQty">
              <ion-icon :icon="add" slot="icon-only"></ion-icon>
            </ion-button>
          </div>
        </div>
      </div>
    </ion-content>

    <ion-footer class="ion-no-border">
      <ion-toolbar class="ion-padding">
        <ion-button expand="block" shape="round" size="large" @click="addToCart" :disabled="!menu" class="cart-btn">
          Add to Cart - Rp {{ ((menu?.price || 0) * quantity).toLocaleString('id-ID') }}
        </ion-button>
      </ion-toolbar>
    </ion-footer>
  </ion-page>
</template>

<script setup lang="ts">
import { ref, onMounted, computed } from 'vue';
import { useRoute, useRouter } from 'vue-router';
import { 
  IonPage, IonHeader, IonToolbar, IonTitle, IonContent, IonButtons, IonBackButton, 
  IonFooter, IonButton, IonIcon 
} from '@ionic/vue';
import { add, remove } from 'ionicons/icons';
import { useMenuStore, MenuItem } from '@/stores/menuStore';
import { useCartStore } from '@/stores/cartStore';

const route = useRoute();
const router = useRouter();
const menuStore = useMenuStore();
const cartStore = useCartStore();

const menu = ref<MenuItem | null>(null);
const quantity = ref(1);

onMounted(() => {
  const idParam = route.params.id;
  if (idParam) {
    const found = menuStore.getMenuById(parseInt(idParam as string, 10));
    if (found) {
      menu.value = found;
    } else {
      router.back();
    }
  }
});

const decreaseQty = () => {
  if (quantity.value > 1) quantity.value--;
};

const increaseQty = () => {
  quantity.value++;
};

const addToCart = () => {
  if (menu.value) {
    cartStore.addToCart(menu.value, quantity.value);
    router.back();
  }
};
</script>

<style scoped>
.image-container {
  width: 100%;
  height: 250px;
  border-radius: 20px;
  overflow: hidden;
  margin-bottom: 24px;
  box-shadow: 0 8px 24px rgba(0,0,0,0.1);
}

.image-container img {
  width: 100%;
  height: 100%;
  object-fit: cover;
}

.info-section {
  padding: 0 8px;
}

.title-row {
  display: flex;
  justify-content: space-between;
  align-items: center;
  margin-bottom: 16px;
}

.title-row h1 {
  font-weight: bold;
  font-size: 24px;
  margin: 0;
  max-width: 65%;
}

.price {
  color: var(--ion-color-primary);
  font-weight: bold;
  font-size: 20px;
  margin: 0;
}

.description {
  color: var(--ion-color-medium);
  line-height: 1.5;
  margin-bottom: 32px;
}

.quantity-selector {
  display: flex;
  justify-content: space-between;
  align-items: center;
  background: var(--ion-color-light-tint);
  padding: 8px 16px;
  border-radius: 16px;
}

.quantity-selector h3 {
  margin: 0;
  font-size: 16px;
  font-weight: 500;
}

.stepper {
  display: flex;
  align-items: center;
  gap: 12px;
}

.stepper ion-button {
  --padding-start: 8px;
  --padding-end: 8px;
  height: 36px;
}

.qty-value {
  font-weight: bold;
  font-size: 18px;
  min-width: 24px;
  text-align: center;
}

.cart-btn {
  --box-shadow: 0 4px 12px rgba(var(--ion-color-primary-rgb), 0.3);
}
</style>
