import type { BookPage, BookSearchCriteria } from '@/types/book';

export async function searchBooks(criteria: BookSearchCriteria = {}): Promise<BookPage> {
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
