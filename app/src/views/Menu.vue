<template>
  <ion-page>
    <ion-header class="ion-no-border">
      <ion-toolbar>
        <ion-title>Full Menu</ion-title>
      </ion-toolbar>
    </ion-header>

    <ion-content class="ion-padding">
      <ion-list lines="none" class="menu-list">
        <ion-item-sliding v-for="menu in menuStore.menus" :key="menu.id" class="list-item-wrapper">
          <ion-item class="menu-list-item" @click="goToDetail(menu.id)">
            <ion-thumbnail slot="start" class="menu-thumbnail">
              <img :src="menu.image" :alt="menu.name" />
            </ion-thumbnail>
            <ion-label>
              <h2>{{ menu.name }}</h2>
              <p class="desc">{{ menu.description }}</p>
              <h3 class="price">Rp {{ menu.price.toLocaleString('id-ID') }}</h3>
            </ion-label>
          </ion-item>

          <ion-item-options side="end">
            <ion-item-option color="primary" @click="addToCart(menu)">
              <ion-icon :icon="cartOutline" slot="icon-only"></ion-icon>
            </ion-item-option>
          </ion-item-options>
        </ion-item-sliding>
      </ion-list>
    </ion-content>
  </ion-page>
</template>

<script setup lang="ts">
import { useRouter } from 'vue-router';
import { 
  IonPage, IonHeader, IonToolbar, IonTitle, IonContent, 
  IonList, IonItem, IonLabel, IonThumbnail, IonItemSliding,
  IonItemOptions, IonItemOption, IonIcon
} from '@ionic/vue';
import { cartOutline } from 'ionicons/icons';
import { useMenuStore, MenuItem } from '@/stores/menuStore';
import { useCartStore } from '@/stores/cartStore';

const router = useRouter();
const menuStore = useMenuStore();
const cartStore = useCartStore();

const goToDetail = (id: number) => {
  router.push(`/menu/${id}`);
};

const addToCart = (menu: MenuItem) => {
  cartStore.addToCart(menu, 1);
};
</script>

<style scoped>
.menu-list {
  background: transparent;
}

.list-item-wrapper {
  margin-bottom: 16px;
  border-radius: 16px;
  box-shadow: 0 2px 10px rgba(0,0,0,0.03);
  overflow: hidden;
}

.menu-list-item {
  --padding-start: 0;
  --inner-padding-end: 16px;
  --background: var(--ion-color-light-tint);
}

.menu-thumbnail {
  width: 80px;
  height: 80px;
  margin: 12px;
  border-radius: 12px;
  overflow: hidden;
}

.menu-thumbnail img {
  width: 100%;
  height: 100%;
  object-fit: cover;
}

.desc {
  font-size: 12px;
  color: var(--ion-color-medium);
  margin-top: 4px;
  display: -webkit-box;
  -webkit-line-clamp: 2;
  -webkit-box-orient: vertical;
  overflow: hidden;
}

.price {
  color: var(--ion-color-primary);
  font-weight: bold;
  margin-top: 8px;
}
</style>
