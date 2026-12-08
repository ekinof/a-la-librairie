import type { Episode } from '@/types/episode';
import type { PaginationCriteria } from '@/types/page';

// Mirrors App\Application\DTO\CitedBookDTO.
export interface CitedBook {
    id: string;
    title: string;
    author: string;
    isbn: string | null;
    episodes: Episode[];
}

// Mirrors App\Application\DTO\SearchBooksPayloadDTO.
export type BookSearchCriteria = PaginationCriteria;
