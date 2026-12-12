import { flushPromises, mount } from '@vue/test-utils';
import { afterEach, beforeEach, describe, expect, it, vi } from 'vitest';
import { createMemoryHistory, createRouter } from 'vue-router';
import { searchBooks } from '@/api/books';
import { i18n } from '@/i18n';
import BooksPage from '@/pages/BooksPage.vue';
import type { BookFilters, BookPage } from '@/types/book';

vi.mock('@/api/books', () => ({ searchBooks: vi.fn() }));

function page(filters: BookFilters): BookPage {
    return { items: [], page: 1, limit: 24, total: 0, filters };
}

beforeEach(() => {
    vi.stubGlobal('IntersectionObserver', class {
        observe(): void {}
        unobserve(): void {}
        disconnect(): void {}
    });
    vi.mocked(searchBooks).mockResolvedValue(page({ types: ['science-fiction'], tags: ['space'] }));
});

afterEach(() => {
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

describe('BooksPage', () => {
    it('searches again at once, with one request per click', async () => {
        const { wrapper, button } = await mountPage();
        expect(searchBooks).toHaveBeenCalledExactlyOnceWith({ page: 1, limit: 24, type: null, tags: [] });

        await button('Science-fiction').trigger('click');
        expect(searchBooks).toHaveBeenCalledTimes(2);
        await button('#espace').trigger('click');
        expect(searchBooks).toHaveBeenCalledTimes(3);
        await flushPromises();

        expect(searchBooks).toHaveBeenLastCalledWith({ page: 1, limit: 24, type: 'science-fiction', tags: ['space'] });
        expect(wrapper.text()).toContain('Aucun livre ne correspond à ces filtres.');
    });

    it('disables the types and the tags that match no book', async () => {
        const { button } = await mountPage();

        expect(button('Science-fiction').attributes('disabled')).toBeUndefined();
        expect(button('Essai').attributes('disabled')).toBeDefined();
        expect(button('#espace').attributes('disabled')).toBeUndefined();
        expect(button('#écologie').attributes('disabled')).toBeDefined();
    });

    it('keeps the previous filters when the search fails, such as with the 429 of the rate limit', async () => {
        const { button } = await mountPage();
        vi.mocked(searchBooks).mockRejectedValueOnce(new Error('POST /api/books/search returned 429'));

        await button('Science-fiction').trigger('click');
        await flushPromises();

        expect(button('Essai').attributes('disabled')).toBeDefined();
        expect(button('#écologie').attributes('disabled')).toBeDefined();
    });

    it('ignores the filters of the previous selection when they arrive last', async () => {
        let resolveFirst!: (result: BookPage) => void;
        const { button } = await mountPage();
        vi.mocked(searchBooks)
            .mockReturnValueOnce(new Promise((resolve) => { resolveFirst = resolve; }))
            .mockResolvedValueOnce(page({ types: ['essay', 'science-fiction'], tags: ['ecology'] }));

        await button('Science-fiction').trigger('click');
        await button('#espace').trigger('click');
        await flushPromises();
        resolveFirst(page({ types: [], tags: [] }));
        await flushPromises();

        expect(button('Essai').attributes('disabled')).toBeUndefined();
        expect(button('#écologie').attributes('disabled')).toBeUndefined();
    });
});
