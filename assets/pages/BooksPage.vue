<script setup lang="ts">
import { computed, onBeforeUnmount, onMounted, ref, useTemplateRef, watch } from 'vue';
import { useI18n } from 'vue-i18n';
import { getBookFilters, searchBooks } from '@/api/books';
import BookCover from '@/components/BookCover.vue';
import BookFilters from '@/components/BookFilters.vue';
import { useInfiniteList } from '@/composables/useInfiniteList';
import type { BookFilters as AvailableFilters, BookTag, BookType } from '@/types/book';
import { shorten } from '@/utils/format';

const PAGE_SIZE = 24;
// The same delay as the episode search. Clicks on several filters in a row send one search and one
// request for the filters, so that the client stays under the rate limit of the API.
const DEBOUNCE_MS = 250;

const { t } = useI18n();
const sentinel = useTemplateRef<HTMLElement>('sentinel');
const type = ref<BookType | null>(null);
const tags = ref<BookTag[]>([]);
// The types and the tags that still match a book. Null until the first answer: then the filters disable
// nothing, and the search still works. During a load and after an error, the previous answer stays.
const available = ref<AvailableFilters | null>(null);

const {
    items: books,
    total,
    loading,
    error,
    hasMore,
    reset,
    loadMore,
} = useInfiniteList(
    (page) => searchBooks({ page, limit: PAGE_SIZE, type: type.value, tags: tags.value }),
    sentinel,
);

const countLabel = computed(() => t('books.count', total.value));
const filtered = computed(() => type.value !== null || tags.value.length > 0);

let filtersGeneration = 0;

// The answer for older filters is ignored when it arrives after the answer for the current ones.
async function loadFilters(): Promise<void> {
    const current = ++filtersGeneration;
    try {
        const result = await getBookFilters({ type: type.value, tags: tags.value });
        if (current === filtersGeneration) {
            available.value = result;
        }
    } catch {
        // The previous answer stays: it is closer to the truth than no answer.
    }
}

onMounted(() => {
    reset();
    void loadFilters();
});
let timer: ReturnType<typeof setTimeout> | undefined;

watch([type, tags], () => {
    clearTimeout(timer);
    timer = setTimeout(() => {
        reset();
        void loadFilters();
    }, DEBOUNCE_MS);
});

onBeforeUnmount(() => clearTimeout(timer));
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
