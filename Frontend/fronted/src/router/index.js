import { createRouter, createWebHistory } from 'vue-router'

const router = createRouter({
    history: createWebHistory(),
    routes: [{
            path: '/',
            name: 'home',
            component: () =>
                import ('@/views/HomeView.vue')
        },
        {
            path: '/Store',
            name: 'Store',
            component: () =>
                import ('@/views/StoreView.vue')
        },
        {
            path: '/products/:id',
            name: 'product-detail',
            component: () =>
                import ('@/views/ProductView.vue')
        },
        {
            path: '/Cart',
            name: 'Cart',
            component: () =>
                import ('@/views/CartView.vue')
        },
        {
            path: '/checkout',
            name: 'checkout',
            component: () =>
                import ('@/views/CheckOutView.vue')
        },
        {
            path: '/About',
            name: 'About',
            component: () =>
                import ('@/views/AboutView.vue')
        },
        {
            path: '/Login',
            name: 'Login',
            component: () =>
                import ('@/views/UserView.vue')
        }, {
            path: '/Profile',
            name: 'Profile',
            component: () =>
                import ('@/views/ProfileView.vue')
        }, {
            path: '/Edit',
            name: 'Edit',
            component: () =>
                import ('@/views/EditProfileView.vue')
        }, {
            path: '/order-confirmation',
            name: 'order-confirmation',
            component: () =>
                import ('@/views/OrderConfirmation.vue')
        },

    ]
})

export default router