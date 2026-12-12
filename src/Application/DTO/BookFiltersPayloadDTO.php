<?php

declare(strict_types=1);

namespace App\Application\DTO;

use App\Application\Query\GetBookFiltersQuery;
use App\Domain\Enum\BookTagEnum;
use App\Domain\Enum\BookTypeEnum;

/**
 * The body of POST /api/books/filters: the criteria of SearchBooksPayloadDTO, without the pagination.
 * assets/types/book.ts mirrors this class.
 */
final readonly class BookFiltersPayloadDTO
{
    /**
     * @param list<BookTagEnum> $tags
     */
    public function __construct(
        public ?BookTypeEnum $type = null,
        public array $tags = [],
    ) {
    }

    public function toQuery(): GetBookFiltersQuery
    {
        return new GetBookFiltersQuery($this->type, $this->tags);
    }
}
