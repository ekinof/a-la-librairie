<script setup lang="ts">
import type { Episode } from '@/types/episode';

defineProps<{ episode: Episode }>();
</script>

<template>
    <article class="episode-card">
        <p class="episode-card__meta">{{ episode.podcast }} · {{ episode.shortTitle }} · {{ episode.date }}</p>
        <h2>{{ episode.title }}</h2>
    </article>
</template>
