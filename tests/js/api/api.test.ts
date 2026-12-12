import { afterEach, describe, expect, it, vi } from 'vitest';
import { getBookFilters, searchBooks } from '@/api/books';
import { getEpisode, searchEpisodes } from '@/api/episodes';

function mockFetch(status: number, body: unknown = {}) {
    const fetchMock = vi.fn().mockResolvedValue(new Response(JSON.stringify(body), { status }));
    vi.stubGlobal('fetch', fetchMock);

    return fetchMock;
}

afterEach(() => {
    vi.unstubAllGlobals();
});

describe('searchEpisodes', () => {
    it('posts the criteria as JSON and returns the page', async () => {
        const page = { page: 1, limit: 50, total: 0, items: [] };
        const fetchMock = mockFetch(200, page);

        await expect(searchEpisodes({ title: 'IA' })).resolves.toEqual(page);
        expect(fetchMock).toHaveBeenCalledWith('/api/episodes/search', expect.objectContaining({
            method: 'POST',
            body: JSON.stringify({ title: 'IA' }),
        }));
    });

    it('throws when the API returns an error, such as the 429 of the rate limit', async () => {
        mockFetch(429);

        await expect(searchEpisodes()).rejects.toThrow('POST /api/episodes/search returned 429');
    });
});

describe('getEpisode', () => {
    it('encodes the slug in the URL', async () => {
        const fetchMock = mockFetch(200, { slug: 'a b' });

        await getEpisode('a b');

        expect(fetchMock).toHaveBeenCalledWith('/api/episodes/a%20b', expect.anything());
    });

    it('returns null when the episode does not exist', async () => {
        mockFetch(404);

        await expect(getEpisode('unknown')).resolves.toBeNull();
    });
});

describe('searchBooks', () => {
    it('throws when the API returns an error', async () => {
        mockFetch(500);

        await expect(searchBooks()).rejects.toThrow('POST /api/books/search returned 500');
    });
});

describe('getBookFilters', () => {
    it('posts the criteria as JSON and returns the types and the tags', async () => {
        const filters = { types: ['essay'], tags: ['ecology'] };
        const fetchMock = mockFetch(200, filters);

        await expect(getBookFilters({ type: 'essay', tags: [] })).resolves.toEqual(filters);
        expect(fetchMock).toHaveBeenCalledWith('/api/books/filters', expect.objectContaining({
            method: 'POST',
            body: JSON.stringify({ type: 'essay', tags: [] }),
        }));
    });
});
