<script setup lang="ts">
import { computed, onMounted, useTemplateRef } from 'vue';
import { useI18n } from 'vue-i18n';
import { searchBooks } from '@/api/books';
import BookCover from '@/components/BookCover.vue';
import { useInfiniteList } from '@/composables/useInfiniteList';
import { shorten } from '@/utils/format';

const PAGE_SIZE = 24;

const { t } = useI18n();
const sentinel = useTemplateRef<HTMLElement>('sentinel');

const {
    items: books,
    total,
    loading,
    error,
    hasMore,
    reset,
    loadMore,
} = useInfiniteList((page) => searchBooks({ page, limit: PAGE_SIZE }), sentinel);

const countLabel = computed(() => t('books.count', total.value));

onMounted(reset);
</script>

<template>
    <section class="hero">
        <div class="hero__text">
            <p class="prompt">$ ls -t ./livres</p>
            <h1 class="hero__title">{{ $t('books.title') }}</h1>
            <p class="hero__lead">{{ $t('books.lead') }}</p>
        </div>
    </section>

    <div class="log-status">
        <span>{{ countLabel }}</span>
    </div>

    <ul class="shelf shelf--spaced">
        <li v-for="(book, index) in books" :key="book.id" class="shelf__item">
            <BookCover :title="book.title" :author="book.author" :index="index" />
            <div class="cited-in">
                <h2 class="cited-in__heading">{{ $t('books.citedIn') }}</h2>
                <ul class="cited-in__list">
                    <li v-for="episode in book.episodes" :key="episode.id">
                        <RouterLink :to="{ name: 'episode', params: { slug: episode.slug } }" class="cited-in__link" :title="episode.title">
                            <span class="cited-in__tag">{{ episode.shortTitle.toLowerCase() }}</span>
                            <span class="cited-in__title">{{ shorten(episode.title, 56) }}</span>
                        </RouterLink>
                    </li>
                </ul>
            </div>
        </li>
    </ul>

    <div ref="sentinel" class="timeline-end">
        <p v-if="error" role="alert">{{ $t('list.failed', { error }) }}</p>
        <template v-if="hasMore || loading">
            <span>{{ loading ? $t('list.loading') : $t('list.scroll') }}</span>
            <button type="button" class="pixel-button" :disabled="loading" @click="loadMore">{{ $t('books.loadMore') }}</button>
        </template>
        <p v-else-if="books.length === 0 && !error">
            {{ $t('books.empty') }}
        </p>
    </div>
</template>
