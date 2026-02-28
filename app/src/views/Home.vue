<template>
  <ion-page>
    <ion-header class="ion-no-border">
      <ion-toolbar>
        <ion-title>RestoMobile</ion-title>
        <ion-buttons slot="end">
          <ion-button router-link="/tabs/cart">
            <ion-icon :icon="cartOutline"></ion-icon>
            <ion-badge color="danger" v-if="cartStore.totalItems > 0">{{ cartStore.totalItems }}</ion-badge>
          </ion-button>
        </ion-buttons>
      </ion-toolbar>
    </ion-header>

    <ion-content class="ion-padding">
      <!-- Promo Banner -->
      <div class="promo-banner">
        <h2>Special Offer!</h2>
        <p>Get 20% off on all Burgers today.</p>
      </div>

      <!-- Categories -->
      <h3 class="section-title">Categories</h3>
      <div class="categories-container">
        <ion-chip 
          v-for="cat in menuStore.categories" :key="cat"
          :color="selectedCategory === cat ? 'primary' : 'medium'"
          @click="selectedCategory = cat"
        >
          <ion-label>{{ cat }}</ion-label>
        </ion-chip>
      </div>

      <!-- Popular Menus -->
      <h3 class="section-title" style="margin-top: 25px;">Popular Menus</h3>
      <div class="popular-container">
        <ion-card v-for="menu in popularMenus" :key="menu.id" class="menu-card" @click="goToDetail(menu.id)">
          <div class="card-img-container">
            <img :src="menu.image" :alt="menu.name" />
          </div>
          <ion-card-header>
            <ion-card-title class="menu-title">{{ menu.name }}</ion-card-title>
            <ion-card-subtitle class="menu-price">Rp {{ menu.price.toLocaleString('id-ID') }}</ion-card-subtitle>
          </ion-card-header>
        </ion-card>
      </div>
    </ion-content>
  </ion-page>
</template>

<script setup lang="ts">
import { ref, computed } from 'vue';
import { useRouter } from 'vue-router';
import { 
  IonPage, IonHeader, IonToolbar, IonTitle, IonContent, 
  IonCard, IonCardHeader, IonCardTitle, IonCardSubtitle,
  IonButtons, IonButton, IonIcon, IonBadge, IonChip, IonLabel
} from '@ionic/vue';
import { cartOutline } from 'ionicons/icons';
import { useMenuStore } from '@/stores/menuStore';
import { useCartStore } from '@/stores/cartStore';

const router = useRouter();
const menuStore = useMenuStore();
const cartStore = useCartStore();

const selectedCategory = ref('All');

const popularMenus = computed(() => {
  let menus = menuStore.popularMenus;
  if (selectedCategory.value !== 'All') {
    menus = menus.filter(m => m.category === selectedCategory.value);
  }
  return menus;
});

const goToDetail = (id: number) => {
  router.push(`/menu/${id}`);
};
</script>

<style scoped>
.promo-banner {
  background: linear-gradient(135deg, var(--ion-color-primary) 0%, var(--ion-color-tertiary) 100%);
  color: white;
  border-radius: 16px;
  padding: 24px;
  margin-bottom: 24px;
  box-shadow: 0 4px 12px rgba(var(--ion-color-primary-rgb), 0.3);
}

.promo-banner h2 {
  margin: 0 0 8px 0;
  font-weight: bold;
}

.section-title {
  font-weight: bold;
  margin-bottom: 16px;
  font-size: 1.2rem;
}

.categories-container {
  display: flex;
  overflow-x: auto;
  padding-bottom: 8px;
  scrollbar-width: none;
}
.categories-container::-webkit-scrollbar {
  display: none;
}

ion-chip {
  margin-right: 8px;
  font-weight: 500;
}

.popular-container {
  display: flex;
  flex-wrap: wrap;
  justify-content: space-between;
}

.menu-card {
  width: 47%;
  margin: 0 0 16px 0;
  border-radius: 16px;
  box-shadow: 0 4px 12px rgba(0,0,0,0.05);
}

.card-img-container {
  width: 100%;
  height: 120px;
  overflow: hidden;
}

.card-img-container img {
  width: 100%;
  height: 100%;
  object-fit: cover;
}

ion-card-header {
  padding: 12px;
}

.menu-title {
  font-size: 14px;
  font-weight: bold;
  white-space: nowrap;
  overflow: hidden;
  text-overflow: ellipsis;
}

.menu-price {
  color: var(--ion-color-primary);
  font-weight: 600;
  margin-top: 4px;
}
</style>
