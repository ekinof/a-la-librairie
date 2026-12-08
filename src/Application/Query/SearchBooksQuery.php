<?php

declare(strict_types=1);

namespace App\Application\Query;

/**
 * Searches the books that the episodes cite, the book cited last first.
 */
final readonly class SearchBooksQuery extends PaginatedQuery
{
}
