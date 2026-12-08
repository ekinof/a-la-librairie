import type { Episode } from '@/types/episode';

export async function fetchEpisodes(): Promise<Episode[]> {
    const response = await fetch('/api/episodes', { headers: { Accept: 'application/json' } });
    if (!response.ok) {
        throw new Error(`GET /api/episodes returned ${response.status}`);
    }

    return response.json();
}
