<script setup lang="ts">
import { computed, onMounted, useTemplateRef } from 'vue';
import { searchEpisodes } from '@/api/episodes';
import EpisodeLogEntry from '@/components/EpisodeLogEntry.vue';
import { useInfiniteList } from '@/composables/useInfiniteList';

const PAGE_SIZE = 5;

const sentinel = useTemplateRef<HTMLElement>('sentinel');

const {
    items: episodes,
    total,
    loading,
    error,
    hasMore,
    reset,
    loadMore,
} = useInfiniteList((page) => searchEpisodes({ page, limit: PAGE_SIZE }), sentinel);

const bookCount = computed(() => episodes.value.reduce((count, episode) => count + episode.books.length, 0));

onMounted(reset);
</script>

<template>
    <section class="hero">
        <div class="hero__text">
            <p class="prompt">$ git log --graph --decorate</p>
            <h1 class="hero__title">{{ $t('timeline.title') }}</h1>
            <p class="hero__lead">{{ $t('timeline.lead') }}</p>
        </div>
        <div class="legend">
            <span class="legend__item"><span class="legend__line legend__line--main" aria-hidden="true"></span>{{ $t('timeline.legend.main') }}</span>
            <span class="legend__item"><span class="legend__line legend__line--branch" aria-hidden="true"></span>{{ $t('timeline.legend.branch') }}</span>
            <span class="legend__item"><span class="legend__line legend__line--tag" aria-hidden="true"></span>{{ $t('timeline.legend.tagOnly') }}</span>
        </div>
    </section>

    <div class="log-status">
        <span class="accent">HEAD → main</span>
        <span>{{ $t('timeline.count', { episodes: episodes.length, total, books: bookCount }) }}</span>
    </div>

    <ol class="timeline">
        <EpisodeLogEntry v-for="episode in episodes" :key="episode.id" :episode="episode" />
    </ol>

    <div ref="sentinel" class="timeline-end">
        <p v-if="error" role="alert">{{ $t('list.failed', { error }) }}</p>
        <template v-if="hasMore || loading">
            <span>{{ loading ? $t('list.loading') : $t('list.scroll') }}</span>
            <button type="button" class="pixel-button" :disabled="loading" @click="loadMore">{{ $t('timeline.loadMore') }}</button>
        </template>
        <p v-else-if="episodes.length === 0 && !error">
            {{ $t('timeline.empty') }}
        </p>
        <span v-else-if="!error" class="accent">{{ $t('timeline.firstEpisode') }}</span>
    </div>
</template>
