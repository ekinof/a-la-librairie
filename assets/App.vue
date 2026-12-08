<script setup lang="ts">
import { RouterLink, RouterView } from 'vue-router';
</script>

<template>
    <header class="site-header">
        <RouterLink to="/">À la librairie</RouterLink>
        <nav>
            <RouterLink to="/episodes">Épisodes</RouterLink>
        </nav>
    </header>
    <main>
        <RouterView />
    </main>
</template>
