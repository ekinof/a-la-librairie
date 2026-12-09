import { flushPromises, mount } from '@vue/test-utils';
import { afterEach, describe, expect, it, vi } from 'vitest';
import { createMemoryHistory, createRouter } from 'vue-router';
import { getEpisode } from '@/api/episodes';
import { i18n } from '@/i18n';
import EpisodePage from '@/pages/EpisodePage.vue';
import type { EpisodeDetails } from '@/types/episode';

vi.mock('@/api/episodes', () => ({ getEpisode: vi.fn() }));

function episode(slug: string, title: string): EpisodeDetails {
    return {
        id: `id-${slug}`,
        title,
        shortTitle: 'S01E02',
        slug,
        date: '2026-01-13',
        podcast: 'À la French',
        youtubeUrl: 'https://www.youtube.com/watch?v=IoWJFSSDrik',
        location: null,
        speakers: [],
        books: [],
    } as EpisodeDetails;
}

afterEach(() => {
    vi.clearAllMocks();
});

describe('EpisodePage', () => {
    it('ignores the error of the previous episode when it arrives after the next episode', async () => {
        let rejectFirst!: (reason: Error) => void;
        vi.mocked(getEpisode)
            .mockReturnValueOnce(new Promise((_, reject) => { rejectFirst = reject; }))
            .mockResolvedValueOnce(episode('b', 'Le deuxième épisode'));
        const router = createRouter({
            history: createMemoryHistory(),
            routes: [
                { path: '/', name: 'timeline', component: { template: '<div />' } },
                { path: '/episodes/:slug', name: 'episode', component: EpisodePage },
                { path: '/livres', name: 'books', component: { template: '<div />' } },
            ],
        });
        await router.push('/episodes/a');
        const wrapper = mount({ template: '<RouterView />' }, { global: { plugins: [i18n, router] } });

        await router.push('/episodes/b');
        await flushPromises();
        rejectFirst(new Error('GET /api/episodes/a returned 429'));
        await flushPromises();

        expect(wrapper.find('[role="alert"]').exists()).toBe(false);
        expect(wrapper.get('h1').text()).toBe('Le deuxième épisode');
    });
});
