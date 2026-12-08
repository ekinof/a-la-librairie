import { createRouter, createWebHistory } from 'vue-router';

export const router = createRouter({
    history: createWebHistory(),
    routes: [
        { path: '/', name: 'timeline', component: () => import('@/pages/TimelinePage.vue') },
        { path: '/episodes/:slug', name: 'episode', component: () => import('@/pages/EpisodePage.vue') },
        { path: '/livres', name: 'books', component: () => import('@/pages/BooksPage.vue') },
        { path: '/:pathMatch(.*)*', name: 'not-found', component: () => import('@/pages/NotFoundPage.vue') },
    ],
    scrollBehavior: (_to, _from, savedPosition) => savedPosition ?? { top: 0 },
});
