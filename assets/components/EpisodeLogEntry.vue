<script setup lang="ts">
import { computed } from 'vue';
import type { EpisodeDetails } from '@/types/episode';
import { formatDate } from '@/utils/format';

const props = defineProps<{ episode: EpisodeDetails }>();

// Each episode is a tag. An episode with books opens a branch, each book is a commit on it, and the
// tag goes on the merge commit. An episode without books is a tag on main, without a new commit.
const hasBooks = computed(() => props.episode.books.length > 0);
// The tag and the branch have different names, as git would refuse an ambiguous reference.
const tagName = computed(() => props.episode.shortTitle.toLowerCase());
const branchName = computed(() => `ep-${tagName.value}`);
const date = computed(() => formatDate(props.episode.date));
</script>

<template>
    <li class="row">
        <div class="graph" aria-hidden="true">
            <span class="graph__main"></span>
            <template v-if="hasBooks">
                <span class="graph__branch graph__branch--head"></span>
                <span class="graph__join"></span>
                <span class="graph__node"></span>
                <span class="graph__tag-link graph__tag-link--branch"></span>
            </template>
            <span v-else class="graph__tag-link"></span>
        </div>
        <div class="episode-head">
            <RouterLink
                class="tag"
                :class="{ 'tag--merged': hasBooks }"
                :to="{ name: 'episode', params: { slug: episode.slug } }"
                :title="episode.title"
            >
                <span class="tag__hole" aria-hidden="true"></span>
                <span class="tag__name">{{ tagName }}</span>
                <span class="tag__separator" aria-hidden="true"></span>
                <span class="tag__title">{{ episode.title }}</span>
                <span class="tag__arrow" aria-hidden="true">→</span>
            </RouterLink>
            <span class="episode-head__status">
                {{ hasBooks ? $t('timeline.merged', { branch: branchName, date }) : $t('timeline.tagOnly', { date }) }}
            </span>
        </div>
    </li>

    <template v-if="hasBooks">
        <li v-for="book in episode.books" :key="book.id" class="row">
            <div class="graph" aria-hidden="true">
                <span class="graph__main"></span>
                <span class="graph__branch"></span>
                <span class="graph__commit"></span>
                <span class="graph__commit-link"></span>
            </div>
            <article class="commit">
                <div class="commit__meta">
                    <span class="commit__hash">{{ book.commitHash }}</span>
                    <span>{{ branchName }}</span>
                </div>
                <div class="commit__heading">
                    <h3 class="commit__title">{{ book.title }}</h3>
                    <p class="commit__author">
                        {{ book.author }}<template v-if="book.isbn"> · ISBN {{ book.isbn }}</template>
                    </p>
                </div>
            </article>
        </li>

        <li class="row">
            <div class="graph" aria-hidden="true">
                <span class="graph__main"></span>
                <span class="graph__branch graph__branch--fork"></span>
                <span class="graph__join"></span>
                <span class="graph__node"></span>
            </div>
            <p class="fork">git checkout -b {{ branchName }} · {{ date }}</p>
        </li>
    </template>
</template>
