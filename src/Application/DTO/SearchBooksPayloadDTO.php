<?php

declare(strict_types=1);

namespace App\Application\DTO;

use App\Application\Query\PaginatedQuery;
use App\Application\Query\SearchBooksQuery;
use App\Domain\Enum\BookTagEnum;
use App\Domain\Enum\BookTypeEnum;

/**
 * The body of POST /api/books/search. assets/types/book.ts mirrors this class.
 */
final readonly class SearchBooksPayloadDTO extends PaginatedPayloadDTO
{
    /**
     * @param list<BookTagEnum> $tags
     */
    public function __construct(
        int $page = 1,
        int $limit = PaginatedQuery::MAX_LIMIT,
        public ?BookTypeEnum $type = null,
        public array $tags = [],
    ) {
        parent::__construct($page, $limit);
    }

    public function toQuery(): SearchBooksQuery
    {
        return new SearchBooksQuery($this->page, $this->limit, $this->type, $this->tags);
    }
}
