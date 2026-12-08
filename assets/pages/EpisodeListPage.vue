<script setup lang="ts">
import { onMounted, ref } from 'vue';
import { fetchEpisodes } from '@/api/episodes';
import EpisodeCard from '@/components/EpisodeCard.vue';
import type { Episode } from '@/types/episode';

const episodes = ref<Episode[]>([]);
const error = ref<string | null>(null);

onMounted(async () => {
    try {
        episodes.value = await fetchEpisodes();
    } catch (e) {
        error.value = e instanceof Error ? e.message : String(e);
    }
});
</script>

<template>
    <h1>Épisodes</h1>
    <p v-if="error">{{ error }}</p>
    <p v-else-if="episodes.length === 0">Aucun épisode.</p>
    <EpisodeCard v-for="episode in episodes" :key="episode.id" :episode="episode" />
</template>
