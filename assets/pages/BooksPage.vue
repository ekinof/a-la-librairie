<script setup lang="ts">
import { computed, onMounted, ref, useTemplateRef, watch } from 'vue';
import { useI18n } from 'vue-i18n';
import { searchBooks } from '@/api/books';
import BookCover from '@/components/BookCover.vue';
import BookFilters from '@/components/BookFilters.vue';
import { useInfiniteList } from '@/composables/useInfiniteList';
import type { BookFilters as AvailableFilters, BookPage, BookTag, BookType } from '@/types/book';
import { shorten } from '@/utils/format';

const PAGE_SIZE = 24;

const { t } = useI18n();
const sentinel = useTemplateRef<HTMLElement>('sentinel');
const type = ref<BookType | null>(null);
const tags = ref<BookTag[]>([]);
// The types and the tags that still match a book, from the last answer of the search. Null until the first
// answer: then the filters disable nothing. After an error, the previous answer stays.
const available = ref<AvailableFilters | null>(null);

// useInfiniteList ignores the pages of older filters: the same goes for their filters.
let generation = 0;

async function loadPage(page: number): Promise<BookPage> {
    const current = generation;
    const result = await searchBooks({ page, limit: PAGE_SIZE, type: type.value, tags: tags.value });
    if (current === generation) {
        available.value = result.filters;
    }

    return result;
}

const {
    items: books,
    total,
    loading,
    error,
    hasMore,
    reset,
    loadMore,
} = useInfiniteList(loadPage, sentinel);

const countLabel = computed(() => t('books.count', total.value));
const filtered = computed(() => type.value !== null || tags.value.length > 0);

onMounted(reset);
watch([type, tags], () => {
    generation++;
    reset();
});
</script>

<template>
    <section class="hero">
        <div class="hero__text">
            <p class="prompt">$ ls -t ./livres</p>
            <h1 class="hero__title">{{ $t('books.title') }}</h1>
            <p class="hero__lead">{{ $t('books.lead') }}</p>
        </div>
    </section>

    <BookFilters v-model:type="type" v-model:tags="tags" :available="available" />

    <div class="log-status">
        <span>{{ countLabel }}</span>
    </div>

    <ul class="shelf shelf--spaced">
        <li v-for="book in books" :key="book.id" class="shelf__item">
            <BookCover :title="book.title" :author="book.author" :type="book.type" />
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
            {{ filtered ? $t('books.emptyFiltered') : $t('books.empty') }}
        </p>
    </div>
</template>
