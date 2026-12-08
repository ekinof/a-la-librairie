<script setup lang="ts">
import { computed, ref, watch } from 'vue';
import { useRoute } from 'vue-router';
import { getEpisode } from '@/api/episodes';
import BookCover from '@/components/BookCover.vue';
import type { EpisodeDetails } from '@/types/episode';
import { formatDate, youtubeId } from '@/utils/format';

const route = useRoute();
const slug = computed(() => String(route.params.slug));

const episode = ref<EpisodeDetails | null>(null);
const notFound = ref(false);
const error = ref<string | null>(null);

const tagName = computed(() => episode.value?.shortTitle.toLowerCase() ?? '');
const videoId = computed(() => (episode.value ? youtubeId(episode.value.youtubeUrl) : null));
const owners = computed(() => episode.value?.speakers.filter((speaker) => speaker.role === 'owner') ?? []);
const guests = computed(() => episode.value?.speakers.filter((speaker) => speaker.role === 'guest') ?? []);

watch(
    slug,
    async (value) => {
        episode.value = null;
        notFound.value = false;
        error.value = null;
        try {
            const result = await getEpisode(value);
            if (value !== slug.value) {
                return;
            }
            episode.value = result;
            notFound.value = result === null;
        } catch (e) {
            if (value !== slug.value) {
                return;
            }
            error.value = e instanceof Error ? e.message : String(e);
        }
    },
    { immediate: true },
);
</script>

<template>
    <RouterLink :to="{ name: 'timeline' }" class="back-link">{{ $t('episode.back') }}</RouterLink>

    <p v-if="error" role="alert" class="page-message">{{ $t('list.failed', { error }) }}</p>

    <section v-else-if="notFound" class="hero">
        <div class="hero__text">
            <p class="prompt">$ git checkout {{ slug }}</p>
            <h1 class="hero__title">{{ $t('episode.notFoundTitle') }}</h1>
            <p class="hero__lead">{{ $t('episode.notFoundLead', { slug }) }}</p>
        </div>
    </section>

    <p v-else-if="!episode" class="page-message">{{ $t('episode.loading') }}</p>

    <template v-else>
        <h1 class="episode-title" :title="episode.title">{{ episode.title }}</h1>

        <section class="episode-overview">
            <figure class="player">
                <iframe
                    v-if="videoId"
                    class="player__frame"
                    :src="`https://www.youtube-nocookie.com/embed/${videoId}`"
                    :title="$t('episode.player', { tag: tagName })"
                    allow="accelerometer; clipboard-write; encrypted-media; gyroscope; picture-in-picture"
                    referrerpolicy="strict-origin-when-cross-origin"
                    allowfullscreen
                ></iframe>
            </figure>

            <aside class="episode-info" :aria-label="$t('episode.info.label')">
                <h2 class="episode-info__heading">{{ $t('episode.info.title') }}</h2>
                <dl class="episode-info__list">
                    <dt>{{ $t('episode.info.episode') }}</dt>
                    <dd class="episode-info__tag">{{ tagName }}</dd>
                    <dt>{{ $t('episode.info.date') }}</dt>
                    <dd>{{ formatDate(episode.date) }}</dd>
                    <dt>{{ $t('episode.info.books') }}</dt>
                    <dd>{{ episode.books.length > 0 ? episode.books.length : $t('episode.info.noBook') }}</dd>
                </dl>
                <a :href="episode.youtubeUrl" target="_blank" rel="noopener" class="dotted-link">{{ $t('episode.info.youtube') }}</a>
            </aside>
        </section>

        <template v-if="episode.speakers.length > 0">
            <h2 class="section-title">{{ $t('episode.speakers') }}</h2>
            <div class="trailers">
                <p class="trailers__prompt">$ git log -1 --format='%(trailers)' {{ tagName }}</p>
                <ul class="trailers__list">
                    <li v-for="speaker in owners" :key="speaker.id" class="trailers__item">
                        <span class="trailers__key">Signed-off-by:</span>
                        <span class="trailers__name">{{ speaker.firstName }} {{ speaker.lastName }}</span>
                        <span v-if="speaker.handle" class="trailers__handle">&lt;{{ speaker.handle }}&gt;</span>
                    </li>
                    <li v-if="owners.length > 0 && guests.length > 0" aria-hidden="true" class="trailers__separator"></li>
                    <li v-for="speaker in guests" :key="speaker.id" class="trailers__item">
                        <span class="trailers__key trailers__key--guest">Co-authored-by:</span>
                        <span class="trailers__name">{{ speaker.firstName }} {{ speaker.lastName }}</span>
                        <span v-if="speaker.handle" class="trailers__handle">&lt;{{ speaker.handle }}&gt;</span>
                    </li>
                </ul>
            </div>
        </template>

        <h2 class="section-title">{{ $t('episode.books') }}</h2>

        <template v-if="episode.books.length > 0">
            <p class="section-prompt">$ git log --oneline main..ep-{{ tagName }}</p>
            <ul class="shelf">
                <li v-for="(book, index) in episode.books" :key="book.id" class="shelf__item">
                    <BookCover :title="book.title" :author="book.author" :index="index" />
                    <span class="shelf__meta">{{ book.commitHash }}<template v-if="book.isbn"> · ISBN {{ book.isbn }}</template></span>
                </li>
            </ul>
        </template>

        <div v-else class="empty-shelf">
            <svg aria-hidden="true" width="168" height="112" viewBox="0 0 21 14" shape-rendering="crispEdges">
                <rect x="0" y="12" width="21" height="2" class="empty-shelf__board"></rect>
                <rect x="3" y="4" width="1" height="8" class="empty-shelf__frame"></rect>
                <rect x="6" y="4" width="1" height="8" class="empty-shelf__frame"></rect>
                <rect x="3" y="4" width="4" height="1" class="empty-shelf__frame"></rect>
                <rect x="8" y="6" width="1" height="6" class="empty-shelf__frame"></rect>
                <rect x="11" y="6" width="1" height="6" class="empty-shelf__frame"></rect>
                <rect x="8" y="6" width="4" height="1" class="empty-shelf__frame"></rect>
                <rect x="14" y="9" width="5" height="1" class="empty-shelf__accent"></rect>
                <rect x="14" y="11" width="5" height="1" class="empty-shelf__accent"></rect>
                <rect x="14" y="9" width="1" height="3" class="empty-shelf__accent"></rect>
                <rect x="18" y="9" width="1" height="3" class="empty-shelf__accent"></rect>
                <rect x="15" y="2" width="1" height="1" class="empty-shelf__accent"></rect>
                <rect x="17" y="1" width="1" height="1" class="empty-shelf__accent"></rect>
                <rect x="16" y="4" width="1" height="1" class="empty-shelf__accent"></rect>
            </svg>
            <div class="empty-shelf__text">
                <p class="empty-shelf__title">{{ $t('episode.emptyTitle') }}</p>
                <p class="empty-shelf__lead">{{ $t('episode.emptyLead') }}</p>
                <RouterLink :to="{ name: 'books' }" class="dotted-link">{{ $t('episode.emptyLink') }}</RouterLink>
            </div>
        </div>
    </template>
</template>
