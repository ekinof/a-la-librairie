import { describe, expect, it } from 'vitest';
import { formatDate, shorten, youtubeId } from '@/utils/format';

describe('formatDate', () => {
    it('formats a date of the API in French', () => {
        expect(formatDate('2026-01-13')).toBe('13 janv. 2026');
    });

    it('keeps the day of the API, whatever the time zone', () => {
        expect(formatDate('2025-12-01')).toBe('1 déc. 2025');
    });
});

describe('shorten', () => {
    it('keeps a text that fits', () => {
        expect(shorten('Les Furtifs', 20)).toBe('Les Furtifs');
    });

    it('cuts after a whole word and adds an ellipsis', () => {
        expect(shorten('Le monde en PLS à cause du code', 20)).toBe('Le monde en PLS à…');
    });

    it('cuts inside a word when the last space is too far from the end', () => {
        expect(shorten('Anticonstitutionnellement long', 12)).toBe('Anticonstit…');
    });

    it('removes the punctuation before the ellipsis', () => {
        expect(shorten('Cloud, avions, hôpitaux, voitures', 15)).toBe('Cloud, avions…');
    });
});

describe('youtubeId', () => {
    it('reads the id of a youtube.com URL', () => {
        expect(youtubeId('https://www.youtube.com/watch?v=IoWJFSSDrik')).toBe('IoWJFSSDrik');
    });

    it('reads the id of a youtu.be URL', () => {
        expect(youtubeId('https://youtu.be/IoWJFSSDrik')).toBe('IoWJFSSDrik');
    });

    it('returns null for a URL without id or an invalid URL', () => {
        expect(youtubeId('https://www.youtube.com/@alafrench')).toBeNull();
        expect(youtubeId('not a URL')).toBeNull();
    });
});
