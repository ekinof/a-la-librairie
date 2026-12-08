<script setup lang="ts">
import { computed, nextTick, ref, useId, watch } from 'vue';
import { useI18n } from 'vue-i18n';
import { useRoute, useRouter } from 'vue-router';
import { searchEpisodes } from '@/api/episodes';
import type { EpisodeDetails } from '@/types/episode';
import { formatDate } from '@/utils/format';

// Two characters, so that "IA" finds the episodes about AI. The API rejects a shorter title:
// see App\Application\DTO\SearchEpisodesPayloadDTO.
const MIN_LENGTH = 2;
// The maximum of the API: see App\Application\Query\PaginatedQuery::MAX_LIMIT.
const LIMIT = 50;
const DEBOUNCE_MS = 250;

const { t } = useI18n();
const route = useRoute();
const router = useRouter();
const listId = useId();

const query = ref('');
const open = ref(false);
const results = ref<EpisodeDetails[]>([]);
const total = ref(0);
const searched = ref('');
const error = ref<string | null>(null);
const active = ref(0);
const page = ref(1);
const loadingMore = ref(false);

const text = computed(() => query.value.trim());
const ready = computed(() => [...text.value].length >= MIN_LENGTH);
const showHint = computed(() => open.value && text.value !== '' && !ready.value);
const showError = computed(() => open.value && ready.value && error.value !== null);
const showEmpty = computed(
    () => open.value && ready.value && error.value === null && searched.value === text.value && results.value.length === 0,
);
const showList = computed(() => open.value && ready.value && results.value.length > 0);
const hasMore = computed(() => results.value.length < total.value);
const moreCount = computed(() => Math.min(LIMIT, total.value - results.value.length));
const items = computed(() => results.value.map((episode) => ({ episode, ...highlight(episode.title) })));
const countLabel = computed(() =>
    total.value > results.value.length
        ? t('search.countPartial', { shown: results.value.length, total: total.value })
        : t('search.count', total.value),
);
const activeId = computed(() => (showList.value ? `${listId}-${active.value}` : undefined));

let timer: ReturnType<typeof setTimeout> | undefined;
let generation = 0;

watch(text, (value) => {
    clearTimeout(timer);
    active.value = 0;
    if (!ready.value) {
        generation++;
        results.value = [];
        searched.value = '';
        error.value = null;

        return;
    }
    timer = setTimeout(async () => {
        const current = ++generation;
        try {
            const result = await searchEpisodes({ title: value, limit: LIMIT });
            if (current !== generation) {
                return;
            }
            results.value = result.items;
            total.value = result.total;
            page.value = 1;
            error.value = null;
        } catch (e) {
            if (current !== generation) {
                return;
            }
            results.value = [];
            error.value = e instanceof Error ? e.message : String(e);
        }
        searched.value = value;
    }, DEBOUNCE_MS);
});

// Loads the next results of the same search. The answer is ignored when the search changed meanwhile.
async function loadMore(): Promise<void> {
    if (loadingMore.value || !hasMore.value) {
        return;
    }
    const current = generation;
    loadingMore.value = true;
    error.value = null;
    try {
        const result = await searchEpisodes({ title: searched.value, page: page.value + 1, limit: LIMIT });
        if (current === generation) {
            results.value.push(...result.items);
            total.value = result.total;
            page.value = result.page;
        }
    } catch (e) {
        if (current === generation) {
            error.value = e instanceof Error ? e.message : String(e);
        }
    } finally {
        loadingMore.value = false;
    }
}

// The list scrolls inside the panel: keep the result that the arrows select in view.
watch(active, async (index) => {
    await nextTick();
    document.getElementById(`${listId}-${index}`)?.scrollIntoView?.({ block: 'nearest' });
});

// Choosing an episode opens its page: the search is then done.
watch(
    () => route.fullPath,
    () => {
        query.value = '';
        open.value = false;
    },
);

function normalize(char: string): string {
    return char.normalize('NFD').replace(/[̀-ͯ]/g, '').toLowerCase();
}

// Splits the title around the first match of the search, without case or accents. The API ignores
// the case but not the accents, so a title that the API returns always has a match here.
function highlight(title: string): { before: string; match: string; after: string } {
    const chars = [...title];
    const needle = [...searched.value].map(normalize).join('');
    const size = [...searched.value].length;
    for (let i = 0; i + size <= chars.length; i++) {
        if (chars.slice(i, i + size).map(normalize).join('') === needle) {
            return { before: chars.slice(0, i).join(''), match: chars.slice(i, i + size).join(''), after: chars.slice(i + size).join('') };
        }
    }

    return { before: title, match: '', after: '' };
}

function onKeydown(event: KeyboardEvent): void {
    if (event.key === 'Escape') {
        query.value = '';
        open.value = false;

        return;
    }
    open.value = true;
    if (!showList.value) {
        return;
    }
    if (event.key === 'ArrowDown') {
        event.preventDefault();
        if (active.value === results.value.length - 1 && hasMore.value) {
            const count = results.value.length;
            const current = generation;
            void loadMore().then(() => {
                if (current === generation && results.value.length > count) {
                    active.value = count;
                }
            });

            return;
        }
        active.value = Math.min(active.value + 1, results.value.length - 1);
    } else if (event.key === 'ArrowUp') {
        event.preventDefault();
        active.value = Math.max(active.value - 1, 0);
    } else if (event.key === 'Enter') {
        event.preventDefault();
        // The results are still the ones of the previous text until the new search answers.
        if (searched.value !== text.value) {
            return;
        }
        const episode = results.value[active.value];
        if (episode) {
            router.push({ name: 'episode', params: { slug: episode.slug } });
        }
    }
}

function onFocusout(event: FocusEvent): void {
    const container = event.currentTarget as HTMLElement;
    if (!(event.relatedTarget instanceof Node) || !container.contains(event.relatedTarget)) {
        open.value = false;
    }
}
</script>

<template>
    <div class="episode-search" @focusout="onFocusout">
        <label class="search" :class="{ 'search--filled': query !== '' }">
            <span class="search__prompt" aria-hidden="true">&gt;</span>
            <span class="visually-hidden">{{ t('search.label') }}</span>
            <input
                v-model="query"
                type="search"
                role="combobox"
                maxlength="255"
                autocomplete="off"
                aria-autocomplete="list"
                :aria-expanded="showList"
                :aria-controls="listId"
                :aria-activedescendant="activeId"
                :placeholder="t('search.placeholder')"
                class="search__input"
                @focus="open = true"
                @keydown="onKeydown"
            />
        </label>

        <p v-if="showHint" class="search-panel search-panel--message">{{ t('search.hint', { min: MIN_LENGTH }) }}</p>
        <p v-else-if="showError" role="alert" class="search-panel search-panel--message">{{ t('list.failed', { error }) }}</p>
        <p v-else-if="showEmpty" class="search-panel search-panel--message">{{ t('search.empty', { text: searched }) }}</p>

        <!-- mousedown keeps the focus in the input, so that the list stays open until the click. -->
        <div v-show="showList" class="search-panel search-panel--list" @mousedown.prevent>
            <ul :id="listId" role="listbox" :aria-label="t('search.results')" class="search-results">
                <li
                    v-for="({ episode, before, match, after }, index) in items"
                    :id="`${listId}-${index}`"
                    :key="episode.id"
                    role="option"
                    :aria-selected="index === active"
                    class="search-result"
                    :class="{ 'search-result--active': index === active }"
                    @mouseenter="active = index"
                >
                    <RouterLink :to="{ name: 'episode', params: { slug: episode.slug } }" class="search-result__link" tabindex="-1">
                        <span class="search-result__tag">{{ episode.shortTitle.toLowerCase() }}</span>
                        <span class="search-result__title" :title="episode.title"
                            >{{ before }}<mark v-if="match" class="search-result__match">{{ match }}</mark>{{ after }}</span
                        >
                        <span class="search-result__meta">
                            {{ formatDate(episode.date) }} · {{ t('search.books', episode.books.length) }}
                        </span>
                    </RouterLink>
                </li>
            </ul>
            <button
                v-if="hasMore"
                type="button"
                tabindex="-1"
                class="search-panel__more"
                :disabled="loadingMore"
                @click="loadMore"
            >
                {{ loadingMore ? t('search.loadingMore') : t('search.more', moreCount) }}
            </button>
            <p class="search-panel__footer">
                {{ countLabel }} · {{ t('search.keys') }}
            </p>
        </div>
    </div>
</template>
