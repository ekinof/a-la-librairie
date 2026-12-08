import { flushPromises, mount } from '@vue/test-utils';
import { afterEach, beforeEach, describe, expect, it, vi } from 'vitest';
import { createMemoryHistory, createRouter } from 'vue-router';
import { searchEpisodes } from '@/api/episodes';
import EpisodeSearch from '@/components/EpisodeSearch.vue';
import { i18n } from '@/i18n';
import type { EpisodeDetails } from '@/types/episode';
import type { Page } from '@/types/page';

vi.mock('@/api/episodes', () => ({ searchEpisodes: vi.fn() }));

const LIMIT = 50;
const TOTAL = 120;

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

// The API of the test has 120 episodes about "IA", and returns them by pages.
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
    it('shows the first 50 results and a button that loads the next ones', async () => {
        const wrapper = await mountSearch();

        expect(wrapper.findAll('[role="option"]')).toHaveLength(LIMIT);
        expect(wrapper.text()).toContain('50 épisodes sur 120');
        expect(wrapper.get('.search-panel__more').text()).toBe('+ 50 épisodes');
    });

    it('loads all the results, page after page, then hides the button', async () => {
        const wrapper = await mountSearch();

        await wrapper.get('.search-panel__more').trigger('click');
        await flushPromises();
        expect(wrapper.findAll('[role="option"]')).toHaveLength(100);
        expect(vi.mocked(searchEpisodes)).toHaveBeenLastCalledWith({ title: 'IA', page: 2, limit: LIMIT });
        expect(wrapper.get('.search-panel__more').text()).toBe('+ 20 épisodes');

        await wrapper.get('.search-panel__more').trigger('click');
        await flushPromises();
        expect(wrapper.findAll('[role="option"]')).toHaveLength(TOTAL);
        expect(wrapper.text()).toContain('120 épisodes');
        expect(wrapper.find('.search-panel__more').exists()).toBe(false);
    });

    it('loads the next results when the arrow goes down past the last result', async () => {
        const wrapper = await mountSearch();
        const input = wrapper.get('input');

        for (let i = 0; i < LIMIT; i++) {
            await input.trigger('keydown', { key: 'ArrowDown' });
        }
        await flushPromises();

        expect(wrapper.findAll('[role="option"]')).toHaveLength(100);
        expect(wrapper.get('[aria-selected="true"]').text()).toContain('Épisode 51');
    });
});

describe('EpisodeSearch when a request fails or the search changes', () => {
    it('removes the error of a failed load when the next load succeeds', async () => {
        const wrapper = await mountSearch();
        vi.mocked(searchEpisodes).mockRejectedValueOnce(new Error('POST /api/episodes/search returned 429'));

        await wrapper.get('.search-panel__more').trigger('click');
        await flushPromises();
        expect(wrapper.find('[role="alert"]').exists()).toBe(true);

        await wrapper.get('.search-panel__more').trigger('click');
        await flushPromises();
        expect(wrapper.findAll('[role="option"]')).toHaveLength(100);
        expect(wrapper.find('[role="alert"]').exists()).toBe(false);
    });

    it('selects the first result of a new search when the next page of the old search arrives late', async () => {
        const wrapper = await mountSearch();
        const input = wrapper.get('input');
        let resolveOldPage!: (value: Page<EpisodeDetails>) => void;
        vi.mocked(searchEpisodes).mockReturnValueOnce(new Promise((resolve) => { resolveOldPage = resolve; }));

        for (let i = 0; i < LIMIT; i++) {
            await input.trigger('keydown', { key: 'ArrowDown' });
        }
        await input.setValue('IA générative');
        await vi.advanceTimersByTimeAsync(300);
        await flushPromises();
        resolveOldPage(apiPage({ page: 2 }));
        await flushPromises();

        expect(wrapper.get('[aria-selected="true"]').text()).toContain('Épisode 1 ');
    });

    it('does not open a result of the previous search while the new search waits', async () => {
        const wrapper = await mountSearch();
        const router = wrapper.vm.$router;
        const input = wrapper.get('input');

        await input.setValue('IA générative');
        await input.trigger('keydown', { key: 'Enter' });
        await flushPromises();

        expect(router.currentRoute.value.name).toBe('timeline');
    });
});

describe('EpisodeSearch with fewer results than a page', () => {
    it('shows all the results without button', async () => {
        vi.mocked(searchEpisodes).mockResolvedValue({ page: 1, limit: LIMIT, total: 19, items: Array.from({ length: 19 }, (_, i) => episode(i + 1)) });
        const wrapper = await mountSearch();

        expect(wrapper.findAll('[role="option"]')).toHaveLength(19);
        expect(wrapper.text()).toContain('19 épisodes');
        expect(wrapper.find('.search-panel__more').exists()).toBe(false);
    });
});
