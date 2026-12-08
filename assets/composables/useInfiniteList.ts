import { computed, onBeforeUnmount, onMounted, ref, type Ref } from 'vue';
import type { Page } from '@/types/page';

/**
 * Loads the pages of a search one after the other, when the sentinel element comes into view.
 * Call reset() to start a new search: the answers to the requests of an older search are ignored.
 * After an error, the next page loads only when loadMore() is called, such as by a button: loading
 * it again at once would send requests in a loop, and keep the client over the rate limit of the API.
 */
export function useInfiniteList<T>(loadPage: (page: number) => Promise<Page<T>>, sentinel: Ref<HTMLElement | null>) {
    const items = ref<T[]>([]) as Ref<T[]>;
    const total = ref(0);
    const page = ref(0);
    const loading = ref(false);
    const error = ref<string | null>(null);
    const hasMore = computed(() => items.value.length < total.value);

    let generation = 0;
    let observer: IntersectionObserver | null = null;

    async function fetchPage(currentGeneration: number, pageNumber: number): Promise<void> {
        loading.value = true;
        error.value = null;
        try {
            const result = await loadPage(pageNumber);
            if (currentGeneration !== generation) {
                return;
            }
            items.value.push(...result.items);
            total.value = result.total;
            page.value = pageNumber;
        } catch (e) {
            if (currentGeneration === generation) {
                error.value = e instanceof Error ? e.message : String(e);
            }
        } finally {
            if (currentGeneration === generation) {
                loading.value = false;
                if (error.value === null) {
                    watchSentinelAgain();
                }
            }
        }
    }

    function reset(): void {
        generation++;
        items.value = [];
        total.value = 0;
        page.value = 0;
        void fetchPage(generation, 1);
    }

    function loadMore(): void {
        if (loading.value || !hasMore.value) {
            return;
        }
        void fetchPage(generation, page.value + 1);
    }

    // The observer reports only changes. When a page does not push the sentinel out of view,
    // observing it again reports that it is still visible, and the next page loads.
    function watchSentinelAgain(): void {
        if (observer && sentinel.value) {
            observer.unobserve(sentinel.value);
            observer.observe(sentinel.value);
        }
    }

    onMounted(() => {
        observer = new IntersectionObserver(
            (entries) => {
                if (error.value === null && entries.some((entry) => entry.isIntersecting)) {
                    loadMore();
                }
            },
            { rootMargin: '200px' },
        );
        if (sentinel.value) {
            observer.observe(sentinel.value);
        }
    });

    onBeforeUnmount(() => observer?.disconnect());

    return { items, total, loading, error, hasMore, reset, loadMore };
}
