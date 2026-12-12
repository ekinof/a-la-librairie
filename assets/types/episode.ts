import type { BookTag, BookType } from '@/types/book';
import type { PaginationCriteria } from '@/types/page';

// Mirrors App\Application\DTO\EpisodeDTO.
export interface Episode {
    id: string;
    title: string;
    shortTitle: string;
    slug: string;
    date: string;
}

// Mirrors App\Application\DTO\SpeakerDTO.
export interface Speaker {
    id: string;
    firstName: string;
    lastName: string;
    role: 'owner' | 'guest';
    handle: string | null;
}

// Mirrors App\Application\DTO\BookDTO.
export interface Book {
    id: string;
    title: string;
    author: string;
    isbn: string | null;
    type: BookType | null;
    tags: BookTag[];
    // The hash that the timeline shows for the book: the start of sha1(episode title + "\n" + book title).
    commitHash: string;
}

// Mirrors App\Application\DTO\EpisodeDetailsDTO.
export interface EpisodeDetails extends Episode {
    youtubeUrl: string;
    location: string | null;
    speakers: Speaker[];
    books: Book[];
}

// Mirrors App\Application\DTO\SearchEpisodesPayloadDTO. The dates use the YYYY-MM-DD format.
export interface EpisodeSearchCriteria extends PaginationCriteria {
    title?: string;
    dateFrom?: string;
    dateTo?: string;
}
