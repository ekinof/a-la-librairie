const dateFormatter = new Intl.DateTimeFormat('fr-FR', { day: 'numeric', month: 'short', year: 'numeric' });

/**
 * Formats a YYYY-MM-DD date of the API, such as "13 janv. 2026".
 */
export function formatDate(date: string): string {
    // new Date('YYYY-MM-DD') reads the date as UTC, and the local date can be the day before.
    const [year, month, day] = date.split('-').map(Number);

    return dateFormatter.format(new Date(year, month - 1, day));
}

/**
 * Cuts a text to at most max characters, after a whole word when the cut keeps most of the text.
 */
export function shorten(text: string, max: number): string {
    if (text.length <= max) {
        return text;
    }
    let cut = text.slice(0, max - 1);
    const lastSpace = cut.lastIndexOf(' ');
    if (lastSpace > max * 0.6) {
        cut = cut.slice(0, lastSpace);
    }

    return `${cut.replace(/[\s,;:.\-–—]+$/, '')}…`;
}

/**
 * Returns the id of a YouTube video from its URL (https://www.youtube.com/watch?v=<id> or https://youtu.be/<id>).
 */
export function youtubeId(url: string): string | null {
    try {
        const parsed = new URL(url);
        if (parsed.hostname === 'youtu.be') {
            return parsed.pathname.slice(1) || null;
        }

        return parsed.searchParams.get('v');
    } catch {
        return null;
    }
}
