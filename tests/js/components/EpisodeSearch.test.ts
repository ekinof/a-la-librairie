import { flushPromises, mount } from '@vue/test-utils';
import { afterEach, beforeEach, describe, expect, it, vi } from 'vitest';
import { createMemoryHistory, createRouter } from 'vue-router';
import { searchEpisodes } from '@/api/episodes';
import EpisodeSearch from '@/components/EpisodeSearch.vue';
import { i18n } from '@/i18n';
import type { EpisodeDetails } from '@/types/episode';
import type { Page } from '@/types/page';

vi.mock('@/api/episodes', () => ({ searchEpisodes: vi.fn() }));

const TOTAL = 19;

function episode(index: number): EpisodeDetails {
    return {
        id: `id-${index}`,
        title: `Épisode ${index} sur l'IA`,
        shortTitle: `S01E${String(index).padStart(2, '0')}`,
        slug: `episode-${index}`,
        date: '2026-01-13',
        podcast: 'À la French',
        youtubeUrl: 'https://www.youtube.com/watch?v=IoWJFSSDrik',
        location: null,
        speakers: [],
        books: [],
    } as EpisodeDetails;
}

// The API of the test has 19 episodes about "IA", and returns them by pages.
function apiPage({ page = 1, limit = 50 }: { page?: number; limit?: number }): Page<EpisodeDetails> {
    const start = (page - 1) * limit;
    const items = Array.from({ length: Math.max(0, Math.min(limit, TOTAL - start)) }, (_, i) => episode(start + i + 1));

    return { page, limit, total: TOTAL, items };
}

async function mountSearch() {
    const router = createRouter({
        history: createMemoryHistory(),
        routes: [
            { path: '/', name: 'timeline', component: { template: '<div />' } },
            { path: '/episodes/:slug', name: 'episode', component: { template: '<div />' } },
        ],
    });
    await router.push('/');
    const wrapper = mount(EpisodeSearch, { global: { plugins: [i18n, router] }, attachTo: document.body });
    const input = wrapper.get('input');
    await input.trigger('focus');
    await input.setValue('IA');
    await vi.advanceTimersByTimeAsync(300);
    await flushPromises();

    return wrapper;
}

beforeEach(() => {
    vi.useFakeTimers();
    vi.mocked(searchEpisodes).mockImplementation((criteria) => Promise.resolve(apiPage(criteria ?? {})));
});

afterEach(() => {
    vi.useRealTimers();
    vi.clearAllMocks();
    document.body.innerHTML = '';
});

describe('EpisodeSearch', () => {
    it('shows the first results and a button that loads the next ones', async () => {
        const wrapper = await mountSearch();

        expect(wrapper.findAll('[role="option"]')).toHaveLength(8);
        expect(wrapper.text()).toContain('8 épisodes sur 19');
        expect(wrapper.find('.search-panel__more').exists()).toBe(true);
    });

    it('loads all the results, page after page, then hides the button', async () => {
        const wrapper = await mountSearch();

        await wrapper.get('.search-panel__more').trigger('click');
        await flushPromises();
        expect(wrapper.findAll('[role="option"]')).toHaveLength(16);
        expect(vi.mocked(searchEpisodes)).toHaveBeenLastCalledWith({ title: 'IA', page: 2, limit: 8 });

        await wrapper.get('.search-panel__more').trigger('click');
        await flushPromises();
        expect(wrapper.findAll('[role="option"]')).toHaveLength(TOTAL);
        expect(wrapper.text()).toContain('19 épisodes');
        expect(wrapper.find('.search-panel__more').exists()).toBe(false);
    });

    it('loads the next results when the arrow goes down past the last result', async () => {
        const wrapper = await mountSearch();
        const input = wrapper.get('input');

        for (let i = 0; i < 8; i++) {
            await input.trigger('keydown', { key: 'ArrowDown' });
        }
        await flushPromises();

        expect(wrapper.findAll('[role="option"]')).toHaveLength(16);
        expect(wrapper.get('[aria-selected="true"]').text()).toContain('Épisode 9');
    });
});
