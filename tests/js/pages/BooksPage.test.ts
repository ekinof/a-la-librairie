import { flushPromises, mount } from '@vue/test-utils';
import { afterEach, beforeEach, describe, expect, it, vi } from 'vitest';
import { createMemoryHistory, createRouter } from 'vue-router';
import { getBookFilters, searchBooks } from '@/api/books';
import { i18n } from '@/i18n';
import BooksPage from '@/pages/BooksPage.vue';

vi.mock('@/api/books', () => ({ searchBooks: vi.fn(), getBookFilters: vi.fn() }));

const DEBOUNCE_MS = 250;

beforeEach(() => {
    // flushPromises() uses setImmediate: only the timers of the debounce are fake.
    vi.useFakeTimers({ toFake: ['setTimeout', 'clearTimeout'] });
    vi.stubGlobal('IntersectionObserver', class {
        observe(): void {}
        unobserve(): void {}
        disconnect(): void {}
    });
    vi.mocked(searchBooks).mockResolvedValue({ items: [], page: 1, limit: 24, total: 0 });
    vi.mocked(getBookFilters).mockResolvedValue({ types: ['science-fiction'], tags: ['space'] });
});

afterEach(() => {
    vi.useRealTimers();
    vi.clearAllMocks();
    vi.unstubAllGlobals();
});

async function mountPage() {
    const router = createRouter({ history: createMemoryHistory(), routes: [{ path: '/', component: BooksPage }] });
    const wrapper = mount(BooksPage, { global: { plugins: [i18n, router] } });
    await flushPromises();
    const button = (text: string) => wrapper.findAll('button').find((item) => item.text() === text)!;

    return { wrapper, button };
}

async function waitForTheDebounce(): Promise<void> {
    vi.advanceTimersByTime(DEBOUNCE_MS);
    await flushPromises();
}

describe('BooksPage', () => {
    it('searches again with the type and the tags of the filters', async () => {
        const { wrapper, button } = await mountPage();
        expect(searchBooks).toHaveBeenLastCalledWith({ page: 1, limit: 24, type: null, tags: [] });
        expect(getBookFilters).toHaveBeenLastCalledWith({ type: null, tags: [] });

        await button('Science-fiction').trigger('click');
        await button('#espace').trigger('click');
        await waitForTheDebounce();

        expect(searchBooks).toHaveBeenLastCalledWith({ page: 1, limit: 24, type: 'science-fiction', tags: ['space'] });
        expect(getBookFilters).toHaveBeenLastCalledWith({ type: 'science-fiction', tags: ['space'] });
        expect(wrapper.text()).toContain('Aucun livre ne correspond à ces filtres.');
    });

    it('sends one search and one request for the filters after clicks in a row', async () => {
        vi.mocked(getBookFilters).mockResolvedValue({ types: ['essay'], tags: ['ecology', 'energy', 'waste'] });
        const { button } = await mountPage();
        vi.mocked(searchBooks).mockClear();
        vi.mocked(getBookFilters).mockClear();

        await button('#écologie').trigger('click');
        await button('#énergie').trigger('click');
        await button('#déchets').trigger('click');
        expect(searchBooks).not.toHaveBeenCalled();

        await waitForTheDebounce();

        expect(searchBooks).toHaveBeenCalledOnce();
        expect(getBookFilters).toHaveBeenCalledOnce();
        expect(getBookFilters).toHaveBeenCalledWith({ type: null, tags: ['ecology', 'energy', 'waste'] });
    });

    it('disables the types and the tags that match no book', async () => {
        const { button } = await mountPage();

        expect(button('Science-fiction').attributes('disabled')).toBeUndefined();
        expect(button('Essai').attributes('disabled')).toBeDefined();
        expect(button('#espace').attributes('disabled')).toBeUndefined();
        expect(button('#écologie').attributes('disabled')).toBeDefined();
    });

    it('keeps the previous filters when the request fails, such as with the 429 of the rate limit', async () => {
        const { button } = await mountPage();
        vi.mocked(getBookFilters).mockRejectedValueOnce(new Error('POST /api/books/filters returned 429'));

        await button('Science-fiction').trigger('click');
        await waitForTheDebounce();

        expect(button('Essai').attributes('disabled')).toBeDefined();
        expect(button('#écologie').attributes('disabled')).toBeDefined();
    });

    it('ignores the filters of the previous selection when they arrive last', async () => {
        let resolveFirst!: (filters: { types: never[]; tags: never[] }) => void;
        vi.mocked(getBookFilters)
            .mockReturnValueOnce(new Promise((resolve) => { resolveFirst = resolve; }))
            .mockResolvedValueOnce({ types: ['essay'], tags: ['ecology'] });
        const { button } = await mountPage();

        await button('Essai').trigger('click');
        await waitForTheDebounce();
        resolveFirst({ types: [], tags: [] });
        await flushPromises();

        expect(button('Manuel').attributes('disabled')).toBeDefined();
        expect(button('#écologie').attributes('disabled')).toBeUndefined();
    });
});
