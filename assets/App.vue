<script setup lang="ts">
import { computed } from 'vue';
import { RouterLink, RouterView, useRoute } from 'vue-router';
import EpisodeSearch from '@/components/EpisodeSearch.vue';

const CHANNEL_URL = 'https://www.youtube.com/@alafrench';

const route = useRoute();
const episodesActive = computed(() => route.name === 'timeline' || route.name === 'episode');
</script>

<template>
    <div class="site">
        <header class="site-header">
            <div class="site-header__inner">
                <RouterLink :to="{ name: 'timeline' }" class="logo">
                    <svg aria-hidden="true" width="32" height="32" viewBox="0 0 8 8" shape-rendering="crispEdges">
                        <rect x="1" y="1" width="6" height="6" class="logo__fill"></rect>
                        <rect x="1" y="1" width="1" height="6" class="logo__ink"></rect>
                        <rect x="3" y="2" width="3" height="1" class="logo__paper"></rect>
                        <rect x="3" y="4" width="2" height="1" class="logo__paper"></rect>
                        <rect x="1" y="7" width="6" height="1" class="logo__ink"></rect>
                    </svg>
                    <i18n-t keypath="site.name" tag="span" class="logo__text">
                        <template #accent><span class="accent">{{ $t('site.accent') }}</span></template>
                    </i18n-t>
                </RouterLink>

                <nav :aria-label="$t('nav.label')" class="main-nav">
                    <RouterLink
                        :to="{ name: 'timeline' }"
                        class="main-nav__link"
                        :class="{ 'main-nav__link--active': episodesActive }"
                        :aria-current="episodesActive ? 'page' : undefined"
                    >
                        {{ $t('nav.episodes') }}
                    </RouterLink>
                    <RouterLink :to="{ name: 'books' }" class="main-nav__link" active-class="main-nav__link--active">{{ $t('nav.books') }}</RouterLink>
                    <a :href="CHANNEL_URL" target="_blank" rel="noopener" class="main-nav__link" :aria-label="$t('nav.channelLabel')">
                        {{ $t('nav.channel') }}
                    </a>
                </nav>

                <EpisodeSearch />
            </div>
        </header>

        <main class="site-main">
            <RouterView />
        </main>

        <footer class="site-footer">
            <div class="site-footer__inner">
                <i18n-t keypath="site.name" tag="span" class="logo__text logo__text--small">
                    <template #accent><span class="accent">{{ $t('site.accent') }}</span></template>
                </i18n-t>
                <span>{{ $t('site.tagline') }}</span>
                <i18n-t keypath="site.credits" tag="p" class="site-footer__credits">
                    <template #author>
                        <a href="https://github.com/ekinof" rel="noopener noreferrer" target="_blank">@ekinof</a>
                    </template>
                </i18n-t>
            </div>
        </footer>
    </div>
</template>
