import type { EpisodeDetails, EpisodeSearchCriteria } from '@/types/episode';
import type { Page } from '@/types/page';

export async function searchEpisodes(criteria: EpisodeSearchCriteria = {}): Promise<Page<EpisodeDetails>> {
    const response = await fetch('/api/episodes/search', {
        method: 'POST',
        headers: { 'Content-Type': 'application/json', Accept: 'application/json' },
        body: JSON.stringify(criteria),
    });
    if (!response.ok) {
        throw new Error(`POST /api/episodes/search returned ${response.status}`);
    }

    return response.json();
}

/**
 * Returns null when the episode does not exist or is deleted.
 */
export async function getEpisode(slug: string): Promise<EpisodeDetails | null> {
    const response = await fetch(`/api/episodes/${encodeURIComponent(slug)}`, {
        headers: { Accept: 'application/json' },
    });
    if (response.status === 404) {
        return null;
    }
    if (!response.ok) {
        throw new Error(`GET /api/episodes/${slug} returned ${response.status}`);
    }

    return response.json();
}
