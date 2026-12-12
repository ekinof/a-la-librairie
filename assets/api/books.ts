import type { BookFilters, BookFiltersCriteria, BookSearchCriteria, CitedBook } from '@/types/book';
import type { Page } from '@/types/page';

export async function searchBooks(criteria: BookSearchCriteria = {}): Promise<Page<CitedBook>> {
    const response = await fetch('/api/books/search', {
        method: 'POST',
        headers: { 'Content-Type': 'application/json', Accept: 'application/json' },
        body: JSON.stringify(criteria),
    });
    if (!response.ok) {
        throw new Error(`POST /api/books/search returned ${response.status}`);
    }

    return response.json();
}

export async function getBookFilters(criteria: BookFiltersCriteria = {}): Promise<BookFilters> {
    const response = await fetch('/api/books/filters', {
        method: 'POST',
        headers: { 'Content-Type': 'application/json', Accept: 'application/json' },
        body: JSON.stringify(criteria),
    });
    if (!response.ok) {
        throw new Error(`POST /api/books/filters returned ${response.status}`);
    }

    return response.json();
}
