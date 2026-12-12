import type { Episode } from '@/types/episode';
import type { Page, PaginationCriteria } from '@/types/page';

// Mirrors App\Domain\Enum\BookTypeEnum, in the order of the filters.
export const BOOK_TYPES = ['essay', 'business', 'science-fiction', 'science', 'manual', 'comic', 'history'] as const;
export type BookType = (typeof BOOK_TYPES)[number];

// Mirrors App\Domain\Enum\BookTagEnum.
export const BOOK_TAGS = [
    'ai',
    'ai-agents',
    'api',
    'chess',
    'cognitive-psychology',
    'color',
    'commerce',
    'computing-history',
    'democracy',
    'demography',
    'digital-economy',
    'disinformation',
    'dystopia',
    'ecology',
    'encryption',
    'energy',
    'geopolitics',
    'globalization',
    'language',
    'low-tech',
    'mathematics',
    'open-source',
    'philosophy',
    'resources',
    'robots',
    'silicon-valley',
    'software-architecture',
    'space',
    'time-travel',
    'waste',
    'web',
] as const;
export type BookTag = (typeof BOOK_TAGS)[number];

// Mirrors App\Application\DTO\CitedBookDTO.
export interface CitedBook {
    id: string;
    title: string;
    author: string;
    isbn: string | null;
    type: BookType | null;
    tags: BookTag[];
    episodes: Episode[];
}

// Mirrors App\Application\DTO\SearchBooksPayloadDTO. A book must have all the tags.
export interface BookSearchCriteria extends PaginationCriteria {
    type?: BookType | null;
    tags?: BookTag[];
}

// Mirrors App\Application\DTO\BookFiltersDTO: the types and the tags that still match a book.
export interface BookFilters {
    types: BookType[];
    tags: BookTag[];
}

// Mirrors App\Application\DTO\BookPageDTO.
export interface BookPage extends Page<CitedBook> {
    filters: BookFilters;
}
