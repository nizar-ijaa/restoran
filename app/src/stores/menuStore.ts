import { defineStore } from 'pinia';

export interface MenuItem {
    id: number;
    name: string;
    description: string;
    price: number;
    image: string;
    category: string;
    popular: boolean;
}

export const useMenuStore = defineStore('menu', {
    state: () => ({
        menus: [
            {
                id: 1,
                name: 'Classic Burger',
                description: 'Juicy beef patty with lettuce, tomato, cheese and our secret sauce.',
                price: 45000,
                image: 'https://images.unsplash.com/photo-1568901346375-23c9450c58cd?ixlib=rb-4.0.3&auto=format&fit=crop&w=800&q=80',
                category: 'Food',
                popular: true
            },
            {
                id: 2,
                name: 'Margherita Pizza',
                description: 'Fresh tomatoes, mozzarella, and basil on a thin crust.',
                price: 65000,
                image: 'https://images.unsplash.com/photo-1574071318508-1cdbab80d002?ixlib=rb-4.0.3&auto=format&fit=crop&w=800&q=80',
                category: 'Food',
                popular: true
            },
            {
                id: 3,
                name: 'Caesar Salad',
                description: 'Crisp romaine lettuce, parmesan cheese, croutons, and Caesar dressing.',
                price: 35000,
                image: 'https://images.unsplash.com/photo-1550304943-4f24f54ddde9?ixlib=rb-4.0.3&auto=format&fit=crop&w=800&q=80',
                category: 'Food',
                popular: false
            },
            {
                id: 4,
                name: 'Iced Latte',
                description: 'Espresso with cold milk and ice.',
                price: 25000,
                image: 'https://images.unsplash.com/photo-1517701550927-30cf4ba1dba5?ixlib=rb-4.0.3&auto=format&fit=crop&w=800&q=80',
                category: 'Drink',
                popular: true
            },
            {
                id: 5,
                name: 'Chocolate Lava Cake',
                description: 'Warm chocolate cake with a gooey center, served with vanilla ice cream.',
                price: 30000,
                image: 'https://images.unsplash.com/photo-1624353365286-3f8d62daad51?ixlib=rb-4.0.3&auto=format&fit=crop&w=800&q=80',
                category: 'Dessert',
                popular: false
            }
        ] as MenuItem[],
        categories: ['All', 'Food', 'Drink', 'Dessert']
    }),
    getters: {
        popularMenus: (state) => state.menus.filter(m => m.popular),
        getMenuById: (state) => (id: number) => state.menus.find(m => m.id === id)
    }
});
