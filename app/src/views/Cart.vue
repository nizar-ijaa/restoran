<template>
  <ion-page>
    <ion-header class="ion-no-border">
      <ion-toolbar>
        <ion-title>Your Cart</ion-title>
        <ion-buttons slot="end">
          <ion-button color="danger" @click="clearCart" v-if="cartStore.items.length > 0">
            Clear
          </ion-button>
        </ion-buttons>
      </ion-toolbar>
    </ion-header>

    <ion-content class="ion-padding">
      <div v-if="cartStore.items.length === 0" class="empty-state">
        <ion-icon :icon="cartOutline" color="medium"></ion-icon>
        <h2>Your cart is empty</h2>
        <p>Looks like you haven't added anything to your cart yet.</p>
        <ion-button router-link="/tabs/menu" shape="round">Browse Menu</ion-button>
      </div>

      <div v-else>
        <ion-list lines="none" class="cart-list">
          <ion-item-sliding v-for="item in cartStore.items" :key="item.id" class="list-item-wrapper">
            <ion-item class="cart-list-item">
              <ion-thumbnail slot="start" class="cart-thumbnail">
                <img :src="item.image" :alt="item.name" />
              </ion-thumbnail>
              <ion-label>
                <h2>{{ item.name }}</h2>
                <h3 class="price">Rp {{ item.price.toLocaleString('id-ID') }}</h3>
                <div class="stepper-small">
                  <ion-button fill="clear" color="medium" size="small" @click.stop="decreaseQty(item)">
                    <ion-icon :icon="remove" slot="icon-only"></ion-icon>
                  </ion-button>
                  <span class="qty-value">{{ item.quantity }}</span>
                  <ion-button fill="clear" color="primary" size="small" @click.stop="increaseQty(item)">
                    <ion-icon :icon="add" slot="icon-only"></ion-icon>
                  </ion-button>
                </div>
              </ion-label>
              <div slot="end" class="item-total">
                Rp {{ (item.price * item.quantity).toLocaleString('id-ID') }}
              </div>
            </ion-item>

            <ion-item-options side="end">
              <ion-item-option color="danger" @click="removeItem(item.id)">
                <ion-icon :icon="trashOutline" slot="icon-only"></ion-icon>
              </ion-item-option>
            </ion-item-options>
          </ion-item-sliding>
        </ion-list>
      </div>
    </ion-content>

    <ion-footer class="ion-no-border" v-if="cartStore.items.length > 0">
      <div class="checkout-section ion-padding">
        <div class="total-row">
          <span>Total</span>
          <span class="total-price">Rp {{ cartStore.totalPrice.toLocaleString('id-ID') }}</span>
        </div>
        <ion-button expand="block" shape="round" size="large" @click="checkout" class="checkout-btn">
          Checkout
        </ion-button>
      </div>
    </ion-footer>
  </ion-page>
</template>

<script setup lang="ts">
import { 
  IonPage, IonHeader, IonToolbar, IonTitle, IonContent, IonButtons, IonButton,
  IonList, IonItemSliding, IonItem, IonThumbnail, IonLabel, IonItemOptions, IonItemOption, IonIcon, IonFooter
} from '@ionic/vue';
import { cartOutline, add, remove, trashOutline } from 'ionicons/icons';
import { useCartStore, CartItem } from '@/stores/cartStore';

const cartStore = useCartStore();

const increaseQty = (item: CartItem) => {
  cartStore.updateQuantity(item.id, item.quantity + 1);
};

const decreaseQty = (item: CartItem) => {
  cartStore.updateQuantity(item.id, item.quantity - 1);
};

const removeItem = (id: number) => {
  cartStore.removeFromCart(id);
};

const clearCart = () => {
  cartStore.clearCart();
};

const checkout = () => {
  alert(`Checkout complete. Total: Rp ${cartStore.totalPrice.toLocaleString('id-ID')}`);
  cartStore.clearCart();
};
</script>

<style scoped>
.empty-state {
  display: flex;
  flex-direction: column;
  justify-content: center;
  align-items: center;
  height: 80%;
  text-align: center;
}

.empty-state ion-icon {
  font-size: 80px;
  margin-bottom: 20px;
  opacity: 0.5;
}

.empty-state h2 {
  font-size: 22px;
  font-weight: bold;
  margin: 0 0 10px 0;
}

.empty-state p {
  color: var(--ion-color-medium);
  margin: 0 0 24px 0;
}

.cart-list {
  background: transparent;
}

.list-item-wrapper {
  margin-bottom: 16px;
  border-radius: 16px;
  box-shadow: 0 2px 10px rgba(0,0,0,0.03);
  overflow: hidden;
}

.cart-list-item {
  --padding-start: 0;
  --inner-padding-end: 16px;
  --background: var(--ion-color-light-tint);
}

.cart-thumbnail {
  width: 70px;
  height: 70px;
  margin: 12px;
  border-radius: 12px;
  overflow: hidden;
}

.cart-thumbnail img {
  width: 100%;
  height: 100%;
  object-fit: cover;
}

.price {
  color: var(--ion-color-medium);
  font-size: 14px;
  margin-top: 4px;
}

.stepper-small {
  display: flex;
  align-items: center;
  gap: 8px;
  margin-top: 8px;
}

.stepper-small ion-button {
  --padding-start: 4px;
  --padding-end: 4px;
  height: 28px;
  margin: 0;
}

.qty-value {
  font-weight: bold;
  font-size: 14px;
}

.item-total {
  font-weight: bold;
  color: var(--ion-color-primary);
}

.checkout-section {
  background: var(--ion-color-light-tint);
  border-top-left-radius: 24px;
  border-top-right-radius: 24px;
  box-shadow: 0 -4px 16px rgba(0,0,0,0.05);
}

.total-row {
  display: flex;
  justify-content: space-between;
  align-items: center;
  margin-bottom: 20px;
  font-size: 18px;
  font-weight: 500;
}

.total-price {
  font-size: 24px;
  font-weight: bold;
  color: var(--ion-color-primary);
}

.checkout-btn {
  --box-shadow: 0 4px 12px rgba(var(--ion-color-primary-rgb), 0.3);
}
</style>
