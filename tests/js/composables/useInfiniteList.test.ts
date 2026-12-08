import { mount } from '@vue/test-utils';
import { afterEach, beforeEach, describe, expect, it, vi } from 'vitest';
import { defineComponent, h, ref } from 'vue';
import { useInfiniteList } from '@/composables/useInfiniteList';
import type { Page } from '@/types/page';

let observerCallback: IntersectionObserverCallback;
let observeCount = 0;

class FakeIntersectionObserver {
    constructor(callback: IntersectionObserverCallback) {
        observerCallback = callback;
    }

    observe(): void {
        observeCount++;
    }

    unobserve(): void {}

    disconnect(): void {}
}

function showSentinel(): void {
    observerCallback([{ isIntersecting: true } as IntersectionObserverEntry], {} as IntersectionObserver);
}

function mountList(loadPage: (page: number) => Promise<Page<string>>) {
    let list!: ReturnType<typeof useInfiniteList<string>>;
    mount(defineComponent({
        setup() {
            const sentinel = ref<HTMLElement | null>(null);
            list = useInfiniteList(loadPage, sentinel);

            return () => h('div', { ref: sentinel });
        },
    }));

    return list;
}

function page(pageNumber: number, items: string[], total: number): Page<string> {
    return { page: pageNumber, limit: 2, total, items };
}

beforeEach(() => {
    observeCount = 0;
    vi.stubGlobal('IntersectionObserver', FakeIntersectionObserver);
});

afterEach(() => {
    vi.unstubAllGlobals();
});

describe('useInfiniteList', () => {
    it('loads the next page when the sentinel comes into view, until the last item', async () => {
        const loadPage = vi.fn((pageNumber: number) => Promise.resolve(
            pageNumber === 1 ? page(1, ['a', 'b'], 3) : page(2, ['c'], 3),
        ));
        const list = mountList(loadPage);

        list.reset();
        await vi.waitFor(() => expect(list.items.value).toEqual(['a', 'b']));
        showSentinel();
        await vi.waitFor(() => expect(list.items.value).toEqual(['a', 'b', 'c']));
        showSentinel();

        expect(list.hasMore.value).toBe(false);
        expect(loadPage).toHaveBeenCalledTimes(2);
    });

    it('ignores the answer of an older search', async () => {
        let resolveOldSearch!: (value: Page<string>) => void;
        const loadPage = vi.fn()
            .mockReturnValueOnce(new Promise<Page<string>>((resolve) => { resolveOldSearch = resolve; }))
            .mockResolvedValueOnce(page(1, ['new'], 1));
        const list = mountList(loadPage);

        list.reset();
        list.reset();
        await vi.waitFor(() => expect(list.items.value).toEqual(['new']));
        resolveOldSearch(page(1, ['old'], 1));
        await Promise.resolve();

        expect(list.items.value).toEqual(['new']);
    });

    it('keeps the error message when a page fails', async () => {
        const list = mountList(() => Promise.reject(new Error('POST /api/episodes/search returned 429')));

        list.reset();

        await vi.waitFor(() => expect(list.error.value).toBe('POST /api/episodes/search returned 429'));
        expect(list.loading.value).toBe(false);
    });

    // With a 429, loading the page again at once would keep the client over the rate limit.
    it('does not load a failed page again until the user asks for it', async () => {
        const loadPage = vi.fn()
            .mockResolvedValueOnce(page(1, ['a', 'b'], 3))
            .mockRejectedValueOnce(new Error('POST /api/episodes/search returned 429'))
            .mockResolvedValueOnce(page(2, ['c'], 3));
        const list = mountList(loadPage);

        list.reset();
        await vi.waitFor(() => expect(list.items.value).toEqual(['a', 'b']));
        showSentinel();
        await vi.waitFor(() => expect(list.error.value).not.toBeNull());
        const observedAfterTheError = observeCount;
        showSentinel();
        await Promise.resolve();

        expect(loadPage).toHaveBeenCalledTimes(2);
        expect(observeCount).toBe(observedAfterTheError);

        list.loadMore();
        await vi.waitFor(() => expect(list.items.value).toEqual(['a', 'b', 'c']));
        expect(list.error.value).toBeNull();
    });
});
