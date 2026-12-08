<?php

declare(strict_types=1);

namespace App\Application\DTO;

use App\Application\Query\SearchBooksQuery;

/**
 * The body of POST /api/books/search. assets/types/book.ts mirrors this class.
 */
final readonly class SearchBooksPayloadDTO extends PaginatedPayloadDTO
{
    public function toQuery(): SearchBooksQuery
    {
        return new SearchBooksQuery($this->page, $this->limit);
    }
}
