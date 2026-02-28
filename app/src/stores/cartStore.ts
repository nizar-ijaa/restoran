import { defineStore } from 'pinia';
import { MenuItem } from './menuStore';

export interface CartItem extends MenuItem {
    quantity: number;
}

export const useCartStore = defineStore('cart', {
    state: () => ({
        items: [] as CartItem[]
    }),
    getters: {
        totalItems: (state) => state.items.reduce((total, item) => total + item.quantity, 0),
        totalPrice: (state) => state.items.reduce((total, item) => total + (item.price * item.quantity), 0)
    },
    actions: {
        addToCart(menu: MenuItem, quantity: number = 1) {
            const existingItem = this.items.find(item => item.id === menu.id);
            if (existingItem) {
                existingItem.quantity += quantity;
            } else {
                this.items.push({ ...menu, quantity });
            }
        },
        removeFromCart(menuId: number) {
            this.items = this.items.filter(item => item.id !== menuId);
        },
        updateQuantity(menuId: number, quantity: number) {
            const item = this.items.find(i => i.id === menuId);
            if (item) {
                if (quantity <= 0) {
                    this.removeFromCart(menuId);
                } else {
                    item.quantity = quantity;
                }
            }
        },
        clearCart() {
            this.items = [];
        }
    }
});
